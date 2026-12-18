<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiop Rapido — Move Faster Across Ethiopia</title>
    <meta name="description" content="On-demand bike taxis, Bajaj autos, city cabs, and express parcel courier across Addis Ababa.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --red: #dc2626;
            --red-dark: #b91c1c;
            --ink: #090d16;
            --slate: #475569;
            --muted: #64748b;
            --surface: #f8fafc;
            --border: #e2e8f0;
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: #ffffff;
            overflow-x: hidden;
        }

        /* Navbar */
        .site-nav {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }
        .logo-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 60%, #991b1b 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px -6px rgba(220, 38, 38, 0.55);
        }
        .nav-pill-link {
            color: var(--slate);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            transition: all 0.18s ease;
        }
        .nav-pill-link:hover {
            color: var(--ink);
            background: #f1f5f9;
        }
        .btn-cta-dark {
            background: var(--ink);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 0.62rem 1.35rem;
            font-weight: 700;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-cta-dark:hover {
            background: var(--red);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px -8px rgba(220, 38, 38, 0.5);
        }
        .btn-cta-red {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            box-shadow: 0 12px 26px -8px rgba(220, 38, 38, 0.55);
            transition: all 0.2s ease;
        }
        .btn-cta-red:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -8px rgba(220, 38, 38, 0.62);
        }

        /* Hero */
        .hero-wrap {
            position: relative;
            padding: 4.5rem 0 5rem;
            background:
                radial-gradient(circle at 82% 24%, rgba(220, 38, 38, 0.1) 0%, transparent 42%),
                radial-gradient(circle at 12% 80%, rgba(15, 23, 42, 0.04) 0%, transparent 40%),
                #ffffff;
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.38rem 0.9rem;
            border-radius: 999px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: var(--red-dark);
            font-size: 0.78rem;
            font-weight: 700;
        }
        .dot-live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a34a;
            animation: pingDot 1.8s infinite;
        }
        @keyframes pingDot {
            0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.65); }
            70% { box-shadow: 0 0 0 8px rgba(22, 163, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
        }
        .hero-headline {
            font-size: clamp(2.4rem, 4.8vw, 3.85rem);
            font-weight: 800;
            line-height: 1.06;
            letter-spacing: -0.04em;
            color: var(--ink);
        }

        /* Uber/Rapido Style Booking Box */
        .booking-widget {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.09);
            border-radius: 22px;
            padding: 1.25rem;
            box-shadow: 0 24px 55px -18px rgba(15, 23, 42, 0.14);
        }
        .widget-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
        }
        .widget-tab {
            border: none;
            background: transparent;
            color: var(--slate);
            font-weight: 700;
            font-size: 0.84rem;
            padding: 0.48rem 1rem;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.16s ease;
        }
        .widget-tab.active {
            background: #ffffff;
            color: var(--ink);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }
        .loc-input-wrap {
            position: relative;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 13px;
            padding: 0.65rem 0.9rem 0.65rem 2.4rem;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .loc-input-wrap:focus-within {
            border-color: var(--ink);
            background: #ffffff;
        }
        .loc-input-wrap input {
            border: none;
            background: transparent;
            width: 100%;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
            outline: none;
        }
        .loc-dot-start, .loc-dot-end {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
        }
        .loc-dot-start {
            border-radius: 50%;
            background: #16a34a;
            box-shadow: 0 0 0 3px #dcfce7;
        }
        .loc-dot-end {
            border-radius: 2px;
            background: var(--red);
            box-shadow: 0 0 0 3px #fee2e2;
        }
        .fare-option-row {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.6rem 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .fare-option-row:hover, .fare-option-row.active {
            border-color: var(--red);
            background: #fff5f5;
        }

        /* Realistic Smartphone Showcase */
        .phone-stage {
            position: relative;
            display: flex;
            justify-content: center;
            padding: 1rem 0;
        }
        .phone-frame {
            width: 320px;
            max-width: 100%;
            background: #0b0f19;
            border-radius: 42px;
            padding: 11px;
            box-shadow:
                0 35px 80px -18px rgba(9, 13, 22, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.12) inset;
            position: relative;
        }
        .phone-screen {
            background: #ffffff;
            border-radius: 32px;
            overflow: hidden;
            position: relative;
        }
        .phone-island {
            width: 96px;
            height: 24px;
            background: #0b0f19;
            border-radius: 999px;
            margin: 10px auto 0;
            position: relative;
            z-index: 5;
        }
        .map-canvas {
            height: 255px;
            background: linear-gradient(160deg, #f1f5f9 0%, #e2e8f0 100%);
            position: relative;
            overflow: hidden;
        }
        .float-pill {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            padding: 0.7rem 0.95rem;
            box-shadow: 0 18px 36px -10px rgba(15, 23, 42, 0.2);
            z-index: 10;
        }
        .float-pill-top {
            top: 28px;
            left: -10px;
        }
        .float-pill-bottom {
            bottom: 85px;
            right: -12px;
        }

        /* Bento Grid */
        .bento-card {
            border-radius: 24px;
            padding: 2rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .bento-card:hover {
            transform: translateY(-4px);
        }
        .bento-crimson {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: #ffffff;
            box-shadow: 0 22px 45px -16px rgba(220, 38, 38, 0.5);
        }
        .bento-obsidian {
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            box-shadow: 0 22px 45px -16px rgba(15, 23, 42, 0.4);
        }
        .bento-light {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: var(--ink);
        }
        .bento-light:hover {
            background: #ffffff;
            box-shadow: 0 18px 40px -16px rgba(15, 23, 42, 0.12);
        }

        /* Audience Switcher */
        .audience-switch {
            display: inline-flex;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 999px;
            gap: 4px;
        }
        .audience-btn {
            border: none;
            background: transparent;
            color: var(--slate);
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.65rem 1.5rem;
            border-radius: 999px;
            transition: all 0.18s ease;
        }
        .audience-btn.active {
            background: var(--ink);
            color: #ffffff;
            box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.25);
        }
        .step-num {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #fef2f2;
            color: var(--red);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .zone-badge {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ink);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
    <!-- Minimalist Glass Navbar -->
    <nav class="navbar navbar-expand-lg site-nav sticky-top py-3">
        <div class="container">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="logo-mark">
                    <x-icon name="brand-bike" size="21" stroke-width="2.1" />
                </span>
                <span class="fs-5 text-dark" style="font-weight: 800; letter-spacing: -0.03em;">
                    Etiop <span class="text-danger">Rapido</span>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <x-icon name="menu" size="22" />
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-lg-1 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-pill-link d-inline-block" href="#rides-bento">Services</a></li>
                    <li class="nav-item"><a class="nav-pill-link d-inline-block" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item"><a class="nav-pill-link d-inline-block" href="#coverage">Nearby Radar</a></li>
                    <li class="nav-item"><a class="nav-pill-link d-inline-block" href="#app-contact">App &amp; Contact</a></li>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="#app-contact" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" style="font-size: 0.85rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.61 1.814L13.793 12 3.61 22.186a1.5 1.5 0 0 1-.61-1.208V3.022c0-.496.24-.94.61-1.208zm11.244 11.247l2.63 2.63-9.84 5.612 7.21-8.242zm3.59-1.994l2.743 1.564c.887.506.887 1.787 0 2.293l-2.743 1.564-2.888-2.888 2.888-2.533zm-10.8-9.36l9.84 5.612-2.63 2.63-7.21-8.242z"/></svg>
                        <span>Google Play</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-cta-dark">
                            <x-icon name="dashboard" size="16" />
                            <span>Open Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-cta-dark">
                            <x-icon name="lock" size="15" />
                            <span>Admin Login</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-wrap">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                    <x-icon name="check-circle" size="18" class="text-success" />
                    <span class="small fw-semibold">{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-kicker mb-3">
                        <span class="dot-live"></span>
                        <span>Global GPS Dispatch • Book Anywhere 24/7</span>
                    </div>

                    <h1 class="hero-headline mb-3">
                        Book anywhere.<br>
                        <span class="text-danger">Nearest captain</span> picks you up.
                    </h1>

                    <p class="text-secondary fs-6 lh-lg mb-4" style="max-width: 500px;">
                        Just like the Rapido app — book a bike, Bajaj auto, cab, or parcel courier from any location and nearby online drivers confirm your request in seconds.
                    </p>

                    <!-- Clean Rapido-style Route & Fare Checker -->
                    <div class="booking-widget mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="widget-tabs">
                                <button type="button" class="widget-tab active" data-mode="ride">
                                    <x-icon name="brand-bike" size="16" class="text-danger" /> Book Ride
                                </button>
                                <button type="button" class="widget-tab" data-mode="parcel">
                                    <x-icon name="parcels" size="16" class="text-primary" /> Send Parcel
                                </button>
                            </div>
                            <span class="small text-muted fw-semibold d-none d-sm-inline">Live GPS • Anywhere</span>
                        </div>

                        <div class="d-flex flex-column gap-2 mb-3">
                            <div class="loc-input-wrap">
                                <span class="loc-dot-start"></span>
                                <input type="text" id="pickupInput" value="Current GPS Location" placeholder="Enter any pickup location">
                            </div>
                            <div class="loc-input-wrap">
                                <span class="loc-dot-end"></span>
                                <input type="text" id="dropInput" value="City Center / Destination" placeholder="Enter any dropoff destination">
                            </div>
                        </div>

                        <!-- Instant Simulated Fare Cards -->
                        <div class="row g-2 mb-3" id="quickFareCards">
                            <div class="col-sm-4">
                                <div class="fare-option-row active" data-fare="55 ETB" data-time="2 min">
                                    <div>
                                        <div class="fw-bold small">Bike</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">2 min</small>
                                    </div>
                                    <span class="fw-bold text-danger small tabular-nums">55 ETB</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="fare-option-row" data-fare="75 ETB" data-time="4 min">
                                    <div>
                                        <div class="fw-bold small">Bajaj</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">4 min</small>
                                    </div>
                                    <span class="fw-bold text-dark small tabular-nums">75 ETB</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="fare-option-row" data-fare="135 ETB" data-time="5 min">
                                    <div>
                                        <div class="fw-bold small">Car / Taxi</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">5 min</small>
                                    </div>
                                    <span class="fw-bold text-dark small tabular-nums">135 ETB</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="small text-muted">
                                Selected: <strong class="text-dark" id="selectedSummary">Bike • 55 ETB • 2 min away</strong>
                            </div>
                            <a href="{{ auth()->check() ? route('rides.create') : route('login') }}" id="heroDispatchCta" data-ride-href="{{ auth()->check() ? route('rides.create') : route('login') }}" data-parcel-href="{{ auth()->check() ? route('parcels.create') : route('login') }}" class="btn-cta-red py-2 px-4" style="border-radius: 11px; font-size: 0.88rem;">
                                <span>{{ auth()->check() ? 'Dispatch Now' : 'Continue to Portal' }}</span>
                                <x-icon name="arrow-right" size="16" />
                            </a>
                        </div>
                    </div>

                    <!-- Trust Numbers -->
                    <div class="d-flex flex-wrap gap-4 pt-1">
                        <div>
                            <div class="fs-4 fw-extrabold tabular-nums" style="font-weight: 800;">{{ max(12, $stats['drivers']) }}+</div>
                            <div class="text-muted small">Verified Captains</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div>
                            <div class="fs-4 fw-extrabold tabular-nums" style="font-weight: 800;">{{ max(25, $stats['orders']) }}+</div>
                            <div class="text-muted small">Trips &amp; Parcels</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div>
                            <div class="fs-4 fw-extrabold tabular-nums" style="font-weight: 800;">4.9 ★</div>
                            <div class="text-muted small">Average Rating</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Smartphone Frame -->
                <div class="col-lg-6">
                    <div class="phone-stage">
                        <!-- Floating Top Badge -->
                        <div class="float-pill float-pill-top d-none d-sm-flex align-items-center gap-2">
                            <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <x-icon name="kyc" size="17" />
                            </div>
                            <div>
                                <div class="fw-bold small lh-1">OTP Protected</div>
                                <small class="text-muted" style="font-size: 0.7rem;">Pickup &amp; Delivery PIN</small>
                            </div>
                        </div>

                        <!-- Smartphone Mockup -->
                        <div class="phone-frame">
                            <div class="phone-screen">
                                <!-- Vector Live City Map -->
                                <div class="map-canvas">
                                    <div class="phone-island"></div>

                                    <!-- Clean Map Grid & Glowing Route SVG -->
                                    <svg viewBox="0 0 320 255" class="w-100 h-100 position-absolute top-0 start-0" fill="none">
                                        <path d="M0 55H320M0 120H320M0 190H320M65 0V255M155 0V255M245 0V255" stroke="#cbd5e1" stroke-width="1" stroke-opacity="0.55"/>
                                        <path d="M-10 90 Q 120 75 180 155 T 330 210" stroke="#ffffff" stroke-width="12" stroke-linecap="round"/>
                                        <!-- Active Route Curve -->
                                        <path d="M70 185 C 110 135, 165 145, 235 80" stroke="#dc2626" stroke-width="4" stroke-linecap="round" stroke-dasharray="6 5"/>
                                        <!-- Pickup Circle -->
                                        <circle cx="70" cy="185" r="11" fill="#16a34a" fill-opacity="0.2"/>
                                        <circle cx="70" cy="185" r="6" fill="#16a34a" stroke="#ffffff" stroke-width="2"/>
                                        <!-- Dropoff Pin -->
                                        <circle cx="235" cy="80" r="12" fill="#dc2626" fill-opacity="0.18"/>
                                        <circle cx="235" cy="80" r="6.5" fill="#dc2626" stroke="#ffffff" stroke-width="2"/>
                                        <!-- Captain Dot Mid-Route -->
                                        <circle cx="152" cy="134" r="14" fill="#090d16"/>
                                    </svg>

                                    <div class="position-absolute top-0 start-0 end-0 p-3 mt-4 d-flex justify-content-between align-items-center" style="z-index: 4;">
                                        <span class="badge bg-white text-dark shadow-sm rounded-pill px-3 py-1 fw-bold" style="font-size: 0.7rem;">
                                            ● Live GPS Radar
                                        </span>
                                        <span class="badge bg-dark text-white shadow-sm rounded-pill px-2 py-1 fw-semibold" style="font-size: 0.68rem;">
                                            2 min away
                                        </span>
                                    </div>
                                </div>

                                <!-- App Bottom Sheet -->
                                <div class="p-3 bg-white">
                                    <div class="mx-auto mb-2 rounded-pill bg-secondary-subtle" style="width: 36px; height: 4px;"></div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span class="badge bg-success-subtle text-success fw-bold" style="font-size: 0.65rem;">CAPTAIN ARRIVING</span>
                                            <h6 class="fw-bold mb-0 mt-1">Dawit Kebede</h6>
                                            <small class="text-muted" style="font-size: 0.72rem;">Yamaha YBR • ET-AA-2-10492</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-extrabold text-danger fs-5 tabular-nums" style="font-weight: 800;">55 ETB</div>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.65rem;">OTP: 5764</span>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 pt-2 border-top">
                                        <div class="flex-fill bg-light rounded-3 p-2 text-center">
                                            <small class="text-muted d-block" style="font-size: 0.65rem;">Payment</small>
                                            <strong class="small">Telebirr / Cash</strong>
                                        </div>
                                        <div class="flex-fill bg-light rounded-3 p-2 text-center">
                                            <small class="text-muted d-block" style="font-size: 0.65rem;">Safety</small>
                                            <strong class="small text-success">SOS Active</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Bottom Badge -->
                        <div class="float-pill float-pill-bottom d-none d-sm-flex align-items-center gap-2">
                            <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <x-icon name="parcels" size="17" />
                            </div>
                            <div>
                                <div class="fw-bold small lh-1">Express Courier</div>
                                <small class="text-muted" style="font-size: 0.7rem;">Door-to-Door in 25 mins</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Section -->
    <section id="rides-bento" class="py-5">
        <div class="container py-4">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="text-danger fw-bold text-uppercase small" style="letter-spacing: 1px;">Our Services</span>
                    <h2 class="fw-bold display-6 mb-0">One network. Four ways to move.</h2>
                </div>
                <p class="text-muted mb-0" style="max-width: 420px;">Whether it's a solo dash across Bole or sending an urgent parcel across town, Etiop Rapido gets it there fast.</p>
            </div>

            <div class="row g-4">
                <!-- Big Feature 1 -->
                <div class="col-lg-6">
                    <div class="bento-card bento-crimson d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 fw-bold mb-3">MOST POPULAR</span>
                            <h3 class="fw-bold mb-2">Rapido Bike Taxi</h3>
                            <p class="text-white text-opacity-75 mb-4" style="max-width: 390px;">Weave past peak-hour congestion anywhere in your city. Affordable per-km rates and fast pickups from the nearest captain.</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top border-white border-opacity-25">
                            <span class="fw-bold">Starting at 35 ETB</span>
                            <div class="rounded-circle bg-white text-danger p-2 d-inline-flex"><x-icon name="brand-bike" size="22" /></div>
                        </div>
                    </div>
                </div>

                <!-- Big Feature 2 -->
                <div class="col-lg-6">
                    <div class="bento-card bento-obsidian d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold mb-3">DUAL-OTP COURIER</span>
                            <h3 class="fw-bold mb-2">Same-Day Parcel Delivery</h3>
                            <p class="text-white text-opacity-75 mb-4" style="max-width: 400px;">Send documents, electronics, and packages safely with sender Pickup OTP, recipient Delivery OTP, live tracking link &amp; Proof of Delivery.</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top border-white border-opacity-25">
                            <span class="fw-bold text-white">2-Wheeler &amp; 3-Wheeler Cargo</span>
                            <div class="rounded-circle bg-white bg-opacity-10 text-white p-2 d-inline-flex"><x-icon name="parcels" size="22" /></div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6">
                    <div class="bento-card bento-light d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <h4 class="fw-bold mb-1">Bajaj &amp; 3-Wheeler</h4>
                            <p class="text-muted small mb-0">Quick neighborhood commutes &amp; cargo drops with transparent upfront ETB pricing.</p>
                        </div>
                        <div class="rounded-4 bg-info-subtle text-info-emphasis p-3 flex-shrink-0">
                            <x-icon name="truck" size="28" />
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6">
                    <div class="bento-card bento-light d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <h4 class="fw-bold mb-1">Private Cars &amp; City Taxis</h4>
                            <p class="text-muted small mb-0">Comfortable sedans for business meetings, airport transfers &amp; scheduled rides.</p>
                        </div>
                        <div class="rounded-4 bg-primary-subtle text-primary p-3 flex-shrink-0">
                            <x-icon name="car" size="28" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Switcher: Riders vs Captains -->
    <section id="how-it-works" class="py-5 bg-light border-top border-bottom">
        <div class="container py-4">
            <div class="text-center mb-4">
                <h2 class="fw-bold display-6 mb-3">Built for Everyone on the Road</h2>
                <div class="audience-switch">
                    <button type="button" class="audience-btn active" data-audience="rider">For Riders &amp; Senders</button>
                    <button type="button" class="audience-btn" data-audience="captain">For Captains &amp; Drivers</button>
                </div>
            </div>

            <!-- Rider / Sender Flow -->
            <div class="row g-4 mt-2" id="audience-rider">
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">01</div>
                        <h5 class="fw-bold mb-2">Pick Ride or Parcel</h5>
                        <p class="text-muted small mb-0">Enter your pickup and destination, see your exact ETB fare upfront, and match with the nearest verified captain.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">02</div>
                        <h5 class="fw-bold mb-2">Share Secure OTP</h5>
                        <p class="text-muted small mb-0">Start your trip or confirm parcel handover with your 4-digit OTP — plus live shareable tracking for peace of mind.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">03</div>
                        <h5 class="fw-bold mb-2">Pay Seamlessly</h5>
                        <p class="text-muted small mb-0">Settle via Telebirr, CBE Birr, or Cash and receive instant digital receipts &amp; Proof of Delivery slips.</p>
                    </div>
                </div>
            </div>

            <!-- Captain Flow -->
            <div class="row g-4 mt-2 d-none" id="audience-captain">
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">01</div>
                        <h5 class="fw-bold mb-2">Fast 4-Doc Digital KYC</h5>
                        <p class="text-muted small mb-0">Upload National ID, Driving License, Vehicle Bolo/RC, and a live selfie directly from your phone to go online.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">02</div>
                        <h5 class="fw-bold mb-2">Earn Daily Incentives</h5>
                        <p class="text-muted small mb-0">Accept both ride &amp; parcel requests, unlock daily trip milestone rewards, and switch between registered vehicles.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="step-num">03</div>
                        <h5 class="fw-bold mb-2">Instant CBE Cashouts</h5>
                        <p class="text-muted small mb-0">Track every ETB in your digital passbook and withdraw earnings straight to your verified bank account anytime.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Global GPS Nearby Matching -->
    <section id="coverage" class="py-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="text-danger fw-bold text-uppercase small" style="letter-spacing: 1px;">Global Live GPS Matching</span>
                <h2 class="fw-bold display-6 mt-1 mb-2">Book From Anywhere. Nearby Captains Confirm.</h2>
                <p class="text-muted mx-auto mb-0" style="max-width: 620px;">
                    No fixed city or area restriction — whenever a user books a ride or parcel anywhere, live GPS finds the closest online captains in their radius so the nearest driver confirms immediately.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="bento-card bento-light">
                        <div class="step-num">01</div>
                        <h5 class="fw-bold mb-2">Any Pickup Location</h5>
                        <p class="text-muted small mb-0">Users drop a pin or search any pickup &amp; dropoff address anywhere — works globally without area limits.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="bento-card bento-light">
                        <div class="step-num">02</div>
                        <h5 class="fw-bold mb-2">Live Nearby Radar</h5>
                        <p class="text-muted small mb-0">Haversine GPS distance automatically scans all online Bikes, Bajaj Autos, Cars &amp; Taxis within your area radius.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="bento-card bento-light">
                        <div class="step-num">03</div>
                        <h5 class="fw-bold mb-2">Closest Driver Confirms</h5>
                        <p class="text-muted small mb-0">Nearest matching captains receive instant high-priority push offers and accept/confirm your trip or parcel in seconds.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="bento-card bento-light">
                        <div class="step-num">04</div>
                        <h5 class="fw-bold mb-2">Live Tracking &amp; OTP</h5>
                        <p class="text-muted small mb-0">Track the assigned captain arriving live on the map, verify with 4-digit OTP, and pay via Cash or digital wallet.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Download & Contact Section -->
    <section id="app-contact" class="py-5 bg-light border-top">
        <div class="container py-3">
            <div class="row g-4 align-items-stretch">
                <!-- App Download Card -->
                <div class="col-lg-6">
                    <div class="bento-card bento-obsidian d-flex flex-column justify-content-between h-100">
                        <div>
                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold mb-3">MOBILE APPS</span>
                            <h2 class="fw-bold mb-2">Download Etiop Rapido</h2>
                            <p class="text-white text-opacity-75 mb-4">
                                Dedicated mobile apps for Passengers &amp; Senders and Fleet Captains — fast bookings, live GPS radar, and instant payouts.
                            </p>

                            <div class="d-flex flex-column gap-3 mb-4">
                                <!-- User App Box -->
                                <div class="p-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255,255,255,0.06);">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <div class="fw-bold text-white">Etiop Rapido — Rider &amp; Parcel App</div>
                                            <small class="text-white text-opacity-75">Book rides &amp; track Dual-OTP deliveries anywhere</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="#app-contact" onclick="showStoreNotice('Rider Android App (Google Play)')" class="btn btn-sm btn-light fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.61 1.814L13.793 12 3.61 22.186a1.5 1.5 0 0 1-.61-1.208V3.022c0-.496.24-.94.61-1.208zm11.244 11.247l2.63 2.63-9.84 5.612 7.21-8.242zm3.59-1.994l2.743 1.564c.887.506.887 1.787 0 2.293l-2.743 1.564-2.888-2.888 2.888-2.533zm-10.8-9.36l9.84 5.612-2.63 2.63-7.21-8.242z"/></svg>
                                                <span>Google Play</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Captain App Box -->
                                <div class="p-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255,255,255,0.06);">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <div class="fw-bold text-white">Etiop Captain — Driver Partner App</div>
                                            <small class="text-white text-opacity-75">Accept nearby trips &amp; cash out earnings instantly</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="#app-contact" onclick="showStoreNotice('Captain Android App (Google Play)')" class="btn btn-sm btn-danger fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.61 1.814L13.793 12 3.61 22.186a1.5 1.5 0 0 1-.61-1.208V3.022c0-.496.24-.94.61-1.208zm11.244 11.247l2.63 2.63-9.84 5.612 7.21-8.242zm3.59-1.994l2.743 1.564c.887.506.887 1.787 0 2.293l-2.743 1.564-2.888-2.888 2.888-2.533zm-10.8-9.36l9.84 5.612-2.63 2.63-7.21-8.242z"/></svg>
                                                <span>Google Play</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="storeAppNotice" class="alert alert-light bg-white bg-opacity-10 text-white border-0 small py-2 px-3 mb-0 d-none"></div>
                    </div>
                </div>

                <!-- Contact & Support Card -->
                <div class="col-lg-6">
                    <div class="bg-white border rounded-4 p-4 p-lg-4 h-100 shadow-sm">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <span class="text-danger fw-bold text-uppercase small" style="letter-spacing: 0.8px;">24/7 Support Desk</span>
                                <h3 class="fw-bold mt-1 mb-1">Contact Us</h3>
                                <p class="text-muted small mb-0">Questions about rides, parcels, or joining as a Captain? Send us a message.</p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                <x-icon name="mail" size="14" class="text-danger" /> support@etioprapido.com
                            </span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                <x-icon name="sos" size="14" class="text-success" /> 24/7 Dispatch Helpdesk
                            </span>
                        </div>

                        <div id="contactFormAlert" class="alert d-none small py-2 px-3 rounded-3 mb-3"></div>

                        <form id="landingContactForm" action="{{ route('landing.contact') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-sm-6">
                                    <label for="contactName" class="form-label small fw-semibold text-secondary mb-1">Your Name</label>
                                    <input type="text" class="form-control bg-light" id="contactName" name="name" placeholder="Full name" required maxlength="120">
                                </div>
                                <div class="col-sm-6">
                                    <label for="contactInfo" class="form-label small fw-semibold text-secondary mb-1">Phone or Email</label>
                                    <input type="text" class="form-control bg-light" id="contactInfo" name="contact" placeholder="+251 / +91 or email" required maxlength="120">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="contactTopic" class="form-label small fw-semibold text-secondary mb-1">Topic</label>
                                <select class="form-select bg-light" id="contactTopic" name="topic" required>
                                    <option value="Rider / Parcel Support">Rider / Parcel Support</option>
                                    <option value="Captain / Driver Onboarding">Captain / Driver Onboarding</option>
                                    <option value="Business Courier Partnership">Business Courier Partnership</option>
                                    <option value="General Inquiry">General Inquiry</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label small fw-semibold text-secondary mb-1">Message</label>
                                <textarea class="form-control bg-light" id="contactMessage" name="message" rows="3" placeholder="How can we help you?" required maxlength="1000"></textarea>
                            </div>
                            <button type="submit" id="contactSubmitBtn" class="btn-cta-red w-100 py-2">
                                <x-icon name="send" size="16" />
                                <span id="contactSubmitText">Send Message</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Minimal Footer -->
    <footer class="border-top py-4 bg-white">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 small text-muted">
            <div class="d-flex align-items-center gap-2">
                <span class="logo-mark" style="width: 30px; height: 30px; border-radius: 8px;">
                    <x-icon name="brand-bike" size="16" />
                </span>
                <strong class="text-dark">Etiop Rapido</strong>
                <span>• Global On-Demand Ride &amp; Courier Network</span>
            </div>
            <div>
                &copy; {{ date('Y') }} Etiop Rapido. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hero Ride / Parcel Mode & Fare Switcher
        (function () {
            const fareSets = {
                ride: [
                    { name: 'Bike', time: '2 min', fare: '55 ETB' },
                    { name: 'Bajaj', time: '4 min', fare: '75 ETB' },
                    { name: 'Car / Taxi', time: '5 min', fare: '135 ETB' }
                ],
                parcel: [
                    { name: '2-Wheeler', time: '3 min', fare: '50 ETB' },
                    { name: '3W Cargo', time: '5 min', fare: '85 ETB' },
                    { name: 'Express Van', time: '8 min', fare: '140 ETB' }
                ]
            };

            const cardsContainer = document.getElementById('quickFareCards');
            const summaryEl = document.getElementById('selectedSummary');

            function bindFareClicks() {
                document.querySelectorAll('.fare-option-row').forEach(row => {
                    row.addEventListener('click', function () {
                        document.querySelectorAll('.fare-option-row').forEach(r => r.classList.remove('active'));
                        this.classList.add('active');
                        const name = this.querySelector('.fw-bold')?.textContent || 'Bike';
                        const fare = this.getAttribute('data-fare') || '55 ETB';
                        const time = this.getAttribute('data-time') || '2 min';
                        if (summaryEl) summaryEl.textContent = `${name} • ${fare} • ${time} away`;
                    });
                });
            }

            document.querySelectorAll('[data-mode]').forEach(tab => {
                tab.addEventListener('click', function () {
                    document.querySelectorAll('[data-mode]').forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const mode = this.getAttribute('data-mode') || 'ride';
                    const cta = document.getElementById('heroDispatchCta');
                    if (cta) {
                        cta.href = mode === 'parcel'
                            ? (cta.getAttribute('data-parcel-href') || cta.href)
                            : (cta.getAttribute('data-ride-href') || cta.href);
                    }
                    const items = fareSets[mode] || fareSets.ride;
                    if (cardsContainer) {
                        cardsContainer.innerHTML = items.map((item, idx) => `
                            <div class="col-sm-4">
                                <div class="fare-option-row ${idx === 0 ? 'active' : ''}" data-fare="${item.fare}" data-time="${item.time}">
                                    <div>
                                        <div class="fw-bold small">${item.name}</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">${item.time}</small>
                                    </div>
                                    <span class="fw-bold ${idx === 0 ? 'text-danger' : 'text-dark'} small tabular-nums">${item.fare}</span>
                                </div>
                            </div>
                        `).join('');
                        bindFareClicks();
                        if (summaryEl) summaryEl.textContent = `${items[0].name} • ${items[0].fare} • ${items[0].time} away`;
                    }
                });
            });

            bindFareClicks();

            // Audience Switcher
            document.querySelectorAll('.audience-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.audience-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const target = this.getAttribute('data-audience');
                    document.getElementById('audience-rider')?.classList.toggle('d-none', target !== 'rider');
                    document.getElementById('audience-captain')?.classList.toggle('d-none', target !== 'captain');
                });
            });

            // App Download Notice
            window.showStoreNotice = function (appName) {
                const notice = document.getElementById('storeAppNotice');
                if (!notice) return;
                notice.textContent = `${appName} build is ready for Android rollout — contact support for direct Google Play / APK access.`;
                notice.classList.remove('d-none');
            };

            // Contact Inquiry AJAX Submission
            document.getElementById('landingContactForm')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;
                const btn = document.getElementById('contactSubmitBtn');
                const btnText = document.getElementById('contactSubmitText');
                const alertBox = document.getElementById('contactFormAlert');

                if (btn) btn.disabled = true;
                if (btnText) btnText.textContent = 'Sending...';
                if (alertBox) alertBox.className = 'alert d-none small py-2 px-3 rounded-3 mb-3';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(data.message || 'Unable to submit right now.');
                    return data;
                })
                .then(data => {
                    form.reset();
                    if (alertBox) {
                        alertBox.textContent = data.message || 'Thank you! Our support team will contact you shortly.';
                        alertBox.className = 'alert alert-success small py-2 px-3 rounded-3 mb-3';
                    }
                })
                .catch(err => {
                    if (alertBox) {
                        alertBox.textContent = err.message || 'Could not send inquiry. Please try again.';
                        alertBox.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                    }
                })
                .finally(() => {
                    if (btn) btn.disabled = false;
                    if (btnText) btnText.textContent = 'Send Message';
                });
            });
        })();
    </script>
</body>
</html>
