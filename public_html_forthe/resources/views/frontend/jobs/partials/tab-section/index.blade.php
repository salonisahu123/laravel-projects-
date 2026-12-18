
@extends('frontend.layouts.app')

@section('title', 'Hospitality Jobs | INSIGHT by HARSH')

@section('content')

<style>
        :root {
            --ih-primary: #184735;
            --ih-secondary: #123729;
            --ih-dark: #0d2219;
            --ih-gold: #d7b56d;
            --ih-gold-light: #f3d99b;
            --ih-white: #ffffff;
            --ih-black: #111111;
            --ih-bg: #f5f2eb; /* Warm premium light cream background matching screenshot */
            --ih-bg-card: #ffffff;
            
            --ih-border: rgba(24, 71, 53, 0.08);
            --ih-border-dark: rgba(255, 255, 255, 0.14);
            
            --ih-shadow: 0 10px 30px rgba(24, 71, 53, 0.03);
            --ih-shadow-hover: 0 20px 40px rgba(24, 71, 53, 0.08);
            --ih-radius: 14px;
            --ih-transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /*===============================
        RESET
        ================================*/
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--ih-bg);
            color: var(--ih-secondary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            line-height: 1.5;
        }

        /*===============================
        FLOATING SOCIAL SIDEBAR (Left)
        ================================*/
        .ih-floating-socials {
            position: fixed;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--ih-primary);
            border-radius: 30px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            padding: 24px 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 10000;
            transition: var(--ih-transition);
        }

        .ih-floating-socials a {
            color: #fff;
            font-size: 20px;
            transition: var(--ih-transition);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
        }

        .ih-floating-socials a:hover {
            color: var(--ih-gold-light);
            background: rgba(255,255,255,0.1);
            transform: scale(1.1);
        }

        /*===============================
        FLOATING CHAT (Right Bottom)
        ================================*/
        .ih-floating-chat {
            position: fixed;
            right: 24px;
            bottom: 24px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            z-index: 10000;
        }

        .ih-chat-tooltip {
            background: var(--ih-dark);
            color: #fff;
            padding: 10px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            position: relative;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: chatBounce 2s infinite;
        }

        .ih-chat-tooltip::after {
            content: '';
            position: absolute;
            bottom: -6px;
            right: 20px;
            border-width: 6px 6px 0;
            border-style: solid;
            border-color: var(--ih-dark) transparent;
            display: block;
            width: 0;
        }

        .ih-chat-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--ih-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 10px 25px rgba(24, 71, 53, 0.25);
            cursor: pointer;
            transition: var(--ih-transition);
        }

        .ih-chat-btn:hover {
            background: var(--ih-dark);
            transform: scale(1.05);
        }

        @keyframes chatBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

 

        /*===============================
        HERO SECTION
        ================================*/
        .ih-hero {
            padding: 160px 0 80px 0;
            text-align: center;
            position: relative;
        }

        .ih-hero-container {
            width: min(1000px, 90%);
            margin: 0 auto;
        }

        .ih-hero-badge {
            display: inline-block;
            background: #efebe2;
            border: 1px solid rgba(215, 181, 109, 0.3);
            color: #8e7a53;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 30px;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        .ih-hero-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px !important;
            font-weight: 800;
            color: var(--ih-primary);
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 24px;
        }

        .ih-hero-subtitle {
            font-size: 17px;
            font-weight: 500;
            color: #55665c;
            line-height: 1.7;
            max-width: 820px;
            margin: 0 auto 40px auto;
        }

        .ih-hero-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .ih-btn-primary {
            background-color: var(--ih-primary);
            color: #ffffff;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(24, 71, 53, 0.18);
            transition: var(--ih-transition);
        }

        .ih-btn-primary:hover {
            background-color: var(--ih-dark);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(24, 71, 53, 0.25);
        }

        .ih-btn-secondary {
            background-color: transparent;
            color: var(--ih-primary);
            padding: 16px 32px;
            border: 1.5px solid rgba(24, 71, 53, 0.25);
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: var(--ih-transition);
        }

        .ih-btn-secondary:hover {
            border-color: var(--ih-primary);
            background-color: rgba(24, 71, 53, 0.04);
            transform: translateY(-2px);
        }

        /*===============================
        MISFIRES SECTION
        ================================*/
        .ih-misfires-section {
            padding: 20px 0;
            width: min(1320px, 90%);
            margin: 0 auto;
        }

        .ih-section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .ih-section-title span {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 800;
            color: var(--ih-gold);
            letter-spacing: 2px;
            display: inline-block;
        }

        .ih-misfires-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .ih-misfire-card {
            background: var(--ih-white);
            border: 1px solid var(--ih-border);
            border-radius: var(--ih-radius);
            padding: 35px;
            box-shadow: var(--ih-shadow);
            transition: var(--ih-transition);
        }

        .ih-misfire-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--ih-shadow-hover);
            border-color: var(--ih-gold);
        }

        .ih-misfire-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--ih-primary);
            margin-bottom: 12px;
        }

        .ih-misfire-card p {
            font-size: 14.5px;
            color: #55665c;
            line-height: 1.6;
        }

        /*===============================
        PROCESS SECTION
        ================================*/
        .ih-process-section {
            padding: 20px 0;
            width: min(1320px, 90%);
            margin: 0 auto;
        }

        .ih-process-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .ih-process-card {
            background: var(--ih-white);
            border: 1px solid var(--ih-border);
            border-radius: var(--ih-radius);
            padding: 35px;
            box-shadow: var(--ih-shadow);
            transition: var(--ih-transition);
            display: flex;
            flex-direction: column;
        }

        .ih-process-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--ih-shadow-hover);
            border-color: var(--ih-gold);
        }

        .ih-process-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .ih-process-icon {
            width: 48px;
            height: 48px;
            background: #f5f2eb;
            color: var(--ih-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: var(--ih-transition);
        }

        .ih-process-card:hover .ih-process-icon {
            background: var(--ih-primary);
            color: #ffffff;
        }

        .ih-process-number {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--ih-gold);
        }

        .ih-process-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--ih-primary);
            margin-bottom: 12px;
        }

        .ih-process-card p {
            font-size: 14px;
            color: #55665c;
            line-height: 1.6;
        }

        /*===============================
        DUAL TARGET CARDS (Hotels / Candidates)
        ================================*/
        .ih-dual-section {
            padding: 20px 0;
            width: min(1320px, 90%);
            margin: 0 auto;
        }

        .ih-dual-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .ih-dual-card {
            background: var(--ih-white);
            border: 1px solid var(--ih-border);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: var(--ih-shadow);
            transition: var(--ih-transition);
        }

        .ih-dual-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--ih-shadow-hover);
            border-color: var(--ih-primary);
        }

        .ih-dual-subtitle {
            font-size: 12px;
            font-weight: 800;
            color: var(--ih-gold);
            letter-spacing: 2px;
            display: block;
            margin-bottom: 20px;
        }

        .ih-dual-card h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--ih-primary);
            margin-bottom: 16px;
            line-height: 1.25;
        }

        .ih-dual-card p {
            font-size: 15px;
            color: #55665c;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .ih-dual-link {
            font-size: 15px;
            font-weight: 700;
            color: var(--ih-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--ih-transition);
        }

        .ih-dual-link i {
            transition: var(--ih-transition);
        }

        .ih-dual-card:hover .ih-dual-link {
            color: var(--ih-gold);
        }

        .ih-dual-card:hover .ih-dual-link i {
            transform: translateX(5px);
        }

        /*===============================
        GREEN CTA BANNER
        ================================*/
        .ih-banner-section {
            padding: 20px 0;
            width: min(1320px, 90%);
            margin: 0 auto;
        }

        .ih-banner-container {
            background: linear-gradient(135deg, #184735 0%, #123729 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 80px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(24, 71, 53, 0.25);
        }

        .ih-banner-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(215, 181, 109, 0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .ih-banner-icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--ih-gold);
            margin-bottom: 24px;
        }

        .ih-banner-container h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.25;
            color:#fff !important;
            letter-spacing: -0.5px;
        }

        .ih-banner-container p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.82);
            max-width: 720px;
            margin: 0 auto 36px auto;
            line-height: 1.6;
        }

        .ih-banner-btn {
            background-color: var(--ih-gold);
            color: var(--ih-primary);
            padding: 16px 36px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(215, 181, 109, 0.25);
            transition: var(--ih-transition);
        }

        .ih-banner-btn:hover {
            background-color: #ffffff;
            color: var(--ih-primary);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255,255,255,0.2);
        }

        /*===============================
        FOOTER CREDITS
        ================================*/
        .ih-footer-text {
            text-align: center;
            padding: 40px 0 60px 0;
            font-size: 13px;
            font-weight: 600;
            color: #839589;
            letter-spacing: 0.5px;
        }

        /*==========================================
        RESPONSIVE BREAKPOINTS (Mobile & Tablet)
        ==========================================*/

        /* Desktop and Tablet Menu Transitions */
        @media (max-width: 991px) {
            .ih-floating-socials {
                display: none;
            }

            .ih-mobile-toggle {
                display: flex;
            }

            .ih-nav {
                position: fixed;
                top: 84px;
                left: -100%;
                width: 320px;
                height: calc(100vh - 84px);
                background: linear-gradient(180deg, #184735, #123729);
                transition: var(--ih-transition);
                overflow-y: auto;
                padding: 30px;
                box-shadow: 0 25px 60px rgba(0,0,0,0.25);
                z-index: 99999;
                display: block;
            }

            .ih-nav.active {
                left: 0;
            }

            .ih-menu {
                display: block;
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }

            .ih-item {
                width: 100%;
                margin-bottom: 15px;
            }

            .ih-link {
                width: 100%;
                display: flex;
                justify-content: space-between;
                padding: 15px 0;
                color: #ffffff !important;
                border-bottom: 1px solid rgba(255,255,255,0.08);
                font-size: 15px;
            }

            .ih-dropdown-menu {
                position: relative;
                top: 0;
                left: 0;
                width: 100%;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
                background: #205741;
                border-radius: 12px;
                margin-top: 10px;
                box-shadow: none;
                border: none;
            }

            .ih-dropdown.active > .ih-dropdown-menu {
                display: block;
            }

            .ih-dropdown-menu li a {
                color: #ffffff;
                padding: 14px 18px;
            }

            .ih-dropdown-menu li:hover > a {
                background: #2d6d54;
                color: #ffffff;
            }

            /* Show hidden menu items in mobile view */
            .ih-desktop-hide {
                display: block !important;
            }

            /* Responsive grids */
            .ih-misfires-grid,
            .ih-process-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .ih-dual-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .ih-actions {
                gap: 12px;
            }

            .ih-login-link {
                display: none; /* Hide desktop login link, handled inside navigation or button on mobile */
            }
        }

        @media (max-width: 768px) {
            .ih-container {
                height: 76px;
            }

            .ih-header.ih-scroll .ih-container {
                height: 72px;
            }

            .ih-nav {
                top: 76px;
                width: 100%;
                height: calc(100vh - 76px);
                padding: 25px;
            }

            .ih-hero {
                padding: 120px 0 60px 0;
            }

            .ih-hero-title {
                font-size: 42px;
            }

            .ih-misfires-grid,
            .ih-process-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .ih-dual-card {
                padding: 40px 30px;
            }

            .ih-banner-container {
                padding: 60px 24px;
            }

            .ih-banner-container h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 576px) {
            .ih-logo-main {
                font-size: 22px;
            }

            .ih-logo-sub {
                font-size: 18px;
            }

            .ih-logo-bottom {
                font-size: 8.5px;
                letter-spacing: 1px;
            }

            .ih-signup-btn {
                display: none; /* Hide on extremely small screen to avoid overlaps */
            }
        }

        /* Scrollbar decoration */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f2f2f2;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--ih-primary);
            border-radius: 50px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--ih-secondary);
        }

        /* Fade-in Animation for elements when scrolling */
        .ih-fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .ih-fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        
        
        /* =========================================================
   INNSIGHT HUMAN-FIT
   PREMIUM HERO BANNER
========================================================= */

.ih-hero {
    position: relative;
    width: 100%;
    min-height: 490px;
    overflow: hidden;

    background:
        radial-gradient(
            circle at 88% 12%,
            rgba(191, 155, 74, 0.16),
            transparent 28%
        ),
        radial-gradient(
            circle at 15% 85%,
            rgba(15, 91, 73, 0.22),
            transparent 32%
        ),
        linear-gradient(
            135deg,
            #082e27 0%,
            #0b3b31 48%,
            #173f34 100%
        );

    color: #ffffff;
}


/* =========================================================
   GRID BACKGROUND
========================================================= */

.ih-grid {
    position: absolute;
    inset: 0;

    background-image:
        linear-gradient(
            rgba(255,255,255,0.045) 1px,
            transparent 1px
        ),
        linear-gradient(
            90deg,
            rgba(255,255,255,0.045) 1px,
            transparent 1px
        );

    background-size: 42px 42px;

    opacity: 0.7;

    pointer-events: none;
}


/* =========================================================
   GLOW CIRCLE
========================================================= */

.ih-hero::before {
    content: "";
    position: absolute;

    width: 430px;
    height: 430px;

    top: -250px;
    right: -40px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(195, 160, 78, 0.10) 0%,
            rgba(195, 160, 78, 0.04) 45%,
            transparent 70%
        );

    border: 1px solid rgba(255,255,255,0.035);

    pointer-events: none;
}


/* =========================================================
   TOP NAVIGATION
========================================================= */

.ih-top-nav {
    position: relative;
    z-index: 5;

    width: min(650px, calc(100% - 40px));

    margin: 34px auto 0;

    display: grid;
    grid-template-columns: repeat(3, 1fr);

    gap: 7px;
}


/* Nav Item */

.ih-nav-item {
    height: 48px;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 10px;

    color: rgba(255,255,255,0.80);

    text-decoration: none;

    font-family: "DM Sans", sans-serif;

    font-size: 14px;
    font-weight: 700;

    border-radius: 11px;

    border: 1px solid rgba(255,255,255,0.13);

    background:
        rgba(255,255,255,0.035);

    backdrop-filter: blur(10px);

    transition:
        all 0.25s ease;
}


/* Nav Hover */

.ih-nav-item:hover {
    color: #ffffff;

    background:
        rgba(255,255,255,0.08);

    border-color:
        rgba(214,170,69,0.30);

    transform: translateY(-1px);
}


/* Nav Icon */

.ih-nav-icon {
    width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 7px;

    color: #d9a82e;

    background:
        rgba(255,255,255,0.07);

    font-size: 13px;
}


/* =========================================================
   HERO CONTAINER
========================================================= */

.ih-hero-container {
    position: relative;
    z-index: 2;

    width: min(1000px, calc(100% - 40px));

    margin: 27px auto 0;

    text-align: center;
}


/* =========================================================
   BADGE
========================================================= */

.ih-hero-badge {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    padding: 9px 17px;

    border-radius: 30px;

    border: 1px solid rgba(255,255,255,0.18);

    background:
        rgba(255,255,255,0.065);

    backdrop-filter: blur(10px);

    color: #e8bb55;

    font-family: "DM Sans", sans-serif;

    font-size: 11px;
    font-weight: 800;

    letter-spacing: 1.15px;

    white-space: nowrap;
}


/* Badge Dot */

.ih-badge-dot {
    width: 8px;
    height: 8px;

    flex: 0 0 8px;

    border-radius: 50%;

    background: #d8a52d;

    box-shadow:
        0 0 0 4px rgba(216,165,45,0.10);
}


/* Badge Separator */

.ih-badge-separator {
    color: rgba(255,255,255,0.45);
}


/* =========================================================
   HERO TITLE
========================================================= */

.ih-hero-title {
    max-width: 780px;

    margin: 24px auto 0;

    color: #ffffff;

    font-family:
        "Playfair Display",
        Georgia,
        serif;

    font-size: clamp(36px, 4.2vw, 56px);

    line-height: 1.04;

    font-weight: 600;

    letter-spacing: -1.6px;
}


/* Gold Second Line */

.ih-hero-title span {
    display: block;

    color: #e5ad3c;
}


/* =========================================================
   SUBTITLE
========================================================= */

.ih-hero-subtitle {
    max-width: 690px;

    margin: 17px auto 0;

    color: rgba(255,255,255,0.92);

    font-family:
        "DM Sans",
        Arial,
        sans-serif;

    font-size: 15px;

    line-height: 1.7;

    font-weight: 500;
}


/* =========================================================
   SEARCH BOX
========================================================= */

.ih-search-box {
    width: min(855px, 100%);

    min-height: 73px;

    margin: 36px auto 0;

    padding: 9px;

    display: flex;
    align-items: center;

    gap: 10px;

    border-radius: 20px;

    border: 1px solid rgba(255,255,255,0.22);

    background:
        rgba(255,255,255,0.075);

    backdrop-filter: blur(14px);

    box-shadow:
        0 15px 40px rgba(0,0,0,0.18);
}


/* =========================================================
   SEARCH INPUT
========================================================= */

.ih-search-input {
    flex: 1;

    height: 53px;

    display: flex;
    align-items: center;

    padding: 0 18px;

    border-radius: 13px;

    background: #ffffff;

    overflow: hidden;
}


/* Search Icon */

.ih-search-input i {
    flex: 0 0 auto;

    margin-right: 14px;

    color: #c58d20;

    font-size: 16px;
}


/* Input */

.ih-search-input input {
    width: 100%;

    height: 100%;

    border: 0;
    outline: 0;

    background: transparent;

    color: #263b36;

    font-family:
        "DM Sans",
        Arial,
        sans-serif;

    font-size: 13px;
}


/* Placeholder */

.ih-search-input input::placeholder {
    color: #8c9290;
    opacity: 1;
}


/* =========================================================
   FIND JOB BUTTON
========================================================= */

.ih-search-btn {
    flex: 0 0 153px;

    height: 53px;

    border: 0;

    border-radius: 13px;

    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 9px;

    color: #ffffff;

    background:
        linear-gradient(
            135deg,
            #dca62c 0%,
            #bd841c 100%
        );

    box-shadow:
        0 9px 22px rgba(198,145,34,0.22);

    font-family:
        "DM Sans",
        Arial,
        sans-serif;

    font-size: 13px;

    font-weight: 800;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
}


/* Button Hover */

.ih-search-btn:hover {
    transform: translateY(-2px);

    box-shadow:
        0 13px 28px rgba(198,145,34,0.32);
}


/* =========================================================
   RESPONSIVE - TABLET
========================================================= */

@media (max-width: 768px) {

    .ih-hero {
        min-height: 540px;
    }

    .ih-top-nav {
        width: calc(100% - 28px);

        margin-top: 22px;
    }

    .ih-nav-item {
        height: 45px;

        font-size: 12px;

        gap: 7px;
    }

    .ih-nav-icon {
        width: 25px;
        height: 25px;

        font-size: 11px;
    }

    .ih-hero-container {
        width: calc(100% - 28px);

        margin-top: 24px;
    }

    .ih-hero-badge {
        font-size: 9px;

        padding: 8px 12px;

        letter-spacing: 0.8px;
    }

    .ih-hero-title {
        font-size: clamp(32px, 7vw, 46px);

        letter-spacing: -1px;
    }

    .ih-hero-subtitle {
        font-size: 13px;

        line-height: 1.6;

        max-width: 600px;
    }

    .ih-search-box {
        margin-top: 28px;
    }
}


/* =========================================================
   RESPONSIVE - MOBILE
========================================================= */

@media (max-width: 560px) {

    .ih-hero {
        min-height: 590px;
    }

    .ih-top-nav {
        grid-template-columns: repeat(3, 1fr);

        gap: 5px;
    }

    .ih-nav-item {
        height: 42px;

        font-size: 10px;

        gap: 5px;
    }

    .ih-nav-icon {
        width: 23px;
        height: 23px;
    }

    .ih-hero-badge {
        max-width: 100%;

        white-space: normal;

        line-height: 1.5;

        text-align: center;

        font-size: 8px;
    }

    .ih-hero-title {
        margin-top: 20px;

        font-size: 34px;

        line-height: 1.08;
    }

    .ih-hero-subtitle {
        margin-top: 14px;

        font-size: 12px;

        line-height: 1.6;
    }

    .ih-search-box {
        flex-direction: column;

        padding: 8px;

        gap: 8px;

        border-radius: 16px;
    }

    .ih-search-input {
        width: 100%;

        height: 50px;
    }

    .ih-search-btn {
        width: 100%;

        height: 50px;

        flex: 0 0 auto;
    }
}


/* =========================================================
   VERY SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .ih-hero-title {
        font-size: 30px;
    }

    .ih-nav-item span:last-child {
        font-size: 9px;
    }

    .ih-hero-subtitle {
        font-size: 11px;
    }
}




/* =========================================
   HERO CTA BUTTONS
========================================= */

.ih-hero-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.ih-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    min-height: 52px;
    padding: 0 24px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.01em;
    transition: all 0.3s ease;
    white-space: nowrap;
}

/* Primary Button */
.ih-btn-primary {
    background: var(--accent, #c8a96b);
    color: #111;
    border: 1px solid var(--accent, #c8a96b);
    box-shadow: 0 10px 30px rgba(200, 169, 107, 0.18);
}

.ih-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 35px rgba(200, 169, 107, 0.28);
}

.ih-btn-primary i {
    font-size: 13px;
    transition: transform 0.3s ease;
}

.ih-btn-primary:hover i {
    transform: translateX(4px);
}


/* Secondary Button */
.ih-btn-secondary {
    background: rgba(255, 255, 255, 0.04);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(8px);
}

.ih-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.09);
    border-color: rgba(255, 255, 255, 0.4);
    transform: translateY(-3px);
}

.ih-btn-secondary i {
    font-size: 13px;
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 600px) {

    .ih-hero-actions {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        margin-top: 25px;
    }

    .ih-btn {
        width: 100%;
        min-height: 50px;
    }

}
    </style>




<section class="ih-hero">

    <div class="ih-hero-container">

        <!-- Badge -->
        <div class="ih-hero-badge">
            <span class="ih-badge-dot"></span>
            HOSPITALITY RECRUITMENT PLATFORM
            <span class="ih-badge-separator">•</span>
            VERIFIED EMPLOYERS
            <span class="ih-badge-separator">•</span>
            PREMIUM JOBS
        </div>

        <!-- Heading -->
        <h1 class="ih-hero-title">
            Hire for the hotel you are —
            <span>and the hotel you want to become.</span>
        </h1>

        <!-- Subtitle -->
        <p class="ih-hero-subtitle">
            Innsight Human-Fit matches hospitality leaders to your property's
            real operating stage, culture, system maturity and growth direction —
            supported by AI, reviewed by people.
        </p>

        <!-- CTA Buttons -->
        <div class="ih-hero-actions">

            <a href="#hotel-diagnostic" class="ih-btn ih-btn-primary">
                <span>Start Hotel Diagnostic</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="#candidate-profile" class="ih-btn ih-btn-secondary">
                <span>Create Candidate Profile</span>
                <i class="fa-solid fa-user-plus"></i>
            </a>

        </div>

    </div>

</section>

    <!-- ================= Misfires Section ================= -->
    <section class="ih-misfires-section ih-fade-in">
        <div class="ih-section-title">
            <span>—— WHY HOTEL HIRING USUALLY MISFIRES ——</span>
        </div>
        <div class="ih-misfires-grid">
            <div class="ih-misfire-card">
                <h3>Resume over reality</h3>
                <p>A polished CV says nothing about whether someone thrives in your actual operating stage.</p>
            </div>
            <div class="ih-misfire-card">
                <h3>Pedigree over fit</h3>
                <p>A five-star name can struggle in an owner-led property &mdash; and a quiet operator can transform it.</p>
            </div>
            <div class="ih-misfire-card">
                <h3>Hope over evidence</h3>
                <p>Most hires rest on a good interview, not on measurable, corroborated achievement.</p>
            </div>
        </div>
    </section>

    <!-- ================= Process Grid Section ================= -->
    <section class="ih-process-section ih-fade-in">
        <div class="ih-process-grid">
            <!-- Card 01 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <span class="ih-process-number">01</span>
                </div>
                <h3>Hotels declare reality</h3>
                <p>A short, empathetic diagnostic places your property among 15 archetypes &mdash; clarity on where you are and where you're going.</p>
            </div>
            <!-- Card 02 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <span class="ih-process-number">02</span>
                </div>
                <h3>Leaders declare fit</h3>
                <p>Candidates build a confidential profile: achievements, work-style, property fit and growth direction.</p>
            </div>
            <!-- Card 03 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-circle-nodes"></i>
                    </div>
                    <span class="ih-process-number">03</span>
                </div>
                <h3>We match on fit, not pedigree</h3>
                <p>A transparent 100-point engine scores capability, stage, culture and evidence &mdash; a human reviews every match.</p>
            </div>
            <!-- Card 04 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="ih-process-number">04</span>
                </div>
                <h3>Property-stage matching</h3>
                <p>Same resume, opposite outcomes &mdash; one thrives in mature systems, the other on a blank page. We match on that.</p>
            </div>
            <!-- Card 05 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <span class="ih-process-number">05</span>
                </div>
                <h3>System-maturity matching</h3>
                <p>Six hotel system levels &times; eight leader personalities. Inversions are flagged, not hidden.</p>
            </div>
            <!-- Card 06 -->
            <div class="ih-process-card">
                <div class="ih-process-header">
                    <div class="ih-process-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <span class="ih-process-number">06</span>
                </div>
                <h3>Privacy-first & consent-based</h3>
                <p>Confidential modes, anonymous previews and approval-before-sharing. DPDP-aligned, with an audit trail.</p>
            </div>
        </div>
    </section>

    <!-- ================= Dual Target Section ================= -->
    <section class="ih-dual-section ih-fade-in">
        <div class="ih-dual-grid">
            <!-- Hotels Side -->
            <div class="ih-dual-card">
                <span class="ih-dual-subtitle">—— FOR HOTELS ——</span>
                <h2>Hire for the property you actually run</h2>
                <p>Run a short diagnostic, define the real problem a role must solve, and see leaders matched to your stage &mdash; not just your job title.</p>
                <a href="#" class="ih-dual-link">Explore the hotel side <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <!-- Candidates Side -->
            <div class="ih-dual-card">
                <span class="ih-dual-subtitle">—— FOR CANDIDATES ——</span>
                <h2>Be matched on fit, not just pedigree</h2>
                <p>Build a confidential profile, show measurable achievements, and control exactly what each hotel can see before anything is shared.</p>
                <a href="#" class="ih-dual-link">Explore the candidate side <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= Banner CTA Section ================= -->
    <section class="ih-banner-section ih-fade-in">
        <div class="ih-banner-container">
            <div class="ih-banner-icon">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2>Register once. Save, edit and control what you share.</h2>
            <p>Hotels and candidates keep a living profile, run diagnostics repeatedly, and decide exactly what each side can see &mdash; with a person behind every match.</p>
            <a href="#" class="ih-banner-btn">Start a fit assessment &rarr;</a>
        </div>
    </section>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- ================= JavaScript ================= -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const header = document.getElementById("ihHeader");
            const mobileBtn = document.getElementById("ihMobileToggle");
            const nav = document.getElementById("ihNav");

            /*==========================================
              SCROLL EFFECT FOR HEADER & COLOR CHANGE
            ==========================================*/
            function checkScroll() {
                if (window.scrollY > 50) {
                    header.classList.add("ih-scroll");
                } else {
                    header.classList.remove("ih-scroll");
                }
            }

            window.addEventListener("scroll", checkScroll);
            window.addEventListener("load", checkScroll);

            /*==========================================
              MOBILE MENU TOGGLE
            ==========================================*/
            if (mobileBtn) {
                mobileBtn.addEventListener("click", function (e) {
                    e.stopPropagation();
                    nav.classList.toggle("active");
                    this.classList.toggle("active");
                    
                    // Rotate the spans for a hamburger-to-close transition
                    const spans = this.querySelectorAll("span");
                    if (this.classList.contains("active")) {
                        spans[0].style.transform = "rotate(45deg) translate(5px, 5px)";
                        spans[1].style.opacity = "0";
                        spans[2].style.transform = "rotate(-45deg) translate(6px, -6px)";
                    } else {
                        spans[0].style.transform = "none";
                        spans[1].style.opacity = "1";
                        spans[2].style.transform = "none";
                    }
                });
            }

            /*==========================================
              MOBILE DROPDOWNS CLICK handler
            ==========================================*/
            document.querySelectorAll(".ih-dropdown > .ih-link").forEach(function (link) {
                link.addEventListener("click", function (e) {
                    if (window.innerWidth <= 991) {
                        e.preventDefault();
                        e.stopPropagation();
                        const parent = this.parentElement;
                        
                        // Toggle active state on clicked dropdown
                        parent.classList.toggle("active");
                        
                        // Toggle arrow rotation
                        const arrow = this.querySelector(".ih-arrow");
                        if (parent.classList.contains("active")) {
                            arrow.style.transform = "rotate(180deg)";
                        } else {
                            arrow.style.transform = "rotate(0deg)";
                        }
                    }
                });
            });

            /*==========================================
              CLOSE MENU ON ESC KEY
            ==========================================*/
            document.addEventListener("keyup", function (e) {
                if (e.key === "Escape") {
                    nav.classList.remove("active");
                    if (mobileBtn) {
                        mobileBtn.classList.remove("active");
                        const spans = mobileBtn.querySelectorAll("span");
                        spans[0].style.transform = "none";
                        spans[1].style.opacity = "1";
                        spans[2].style.transform = "none";
                    }
                }
            });

            /*==========================================
              CLOSE MENU CLICKING OUTSIDE
            ==========================================*/
            document.addEventListener("click", function (e) {
                if (nav && !nav.contains(e.target) && mobileBtn && !mobileBtn.contains(e.target)) {
                    nav.classList.remove("active");
                    mobileBtn.classList.remove("active");
                    const spans = mobileBtn.querySelectorAll("span");
                    spans[0].style.transform = "none";
                    spans[1].style.opacity = "1";
                    spans[2].style.transform = "none";
                }
            });

            /*==========================================
              PREVENT MENU FLICKER ON RESIZE
            ==========================================*/
            window.addEventListener("resize", function () {
                if (window.innerWidth > 991) {
                    nav.classList.remove("active");
                    if (mobileBtn) {
                        mobileBtn.classList.remove("active");
                        const spans = mobileBtn.querySelectorAll("span");
                        spans[0].style.transform = "none";
                        spans[1].style.opacity = "1";
                        spans[2].style.transform = "none";
                    }
                }
            });

            /*==========================================
              FADE-IN OBSERVER ON SCROLL
            ==========================================*/
            const fadeElements = document.querySelectorAll(".ih-fade-in");
            const observerOptions = {
                threshold: 0.1,
                rootMargin: "0px 0px -50px 0px"
            };

            const observer = new IntersectionObserver(function (entries, observer) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            fadeElements.forEach(el => {
                observer.observe(el);
            });
        });
    </script>


@endsection