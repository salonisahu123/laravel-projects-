@extends('frontend.layouts.app')

@section('title', 'Candidates | Hospitality Jobs | INSIGHT by HARSH')

@section('content')

<style>

/* =========================================================
   CANDIDATES PAGE
========================================================= */

.candidate-page {
    --green: #0b3d32;
    --green-dark: #062c25;
    --green-light: #174d40;
    --gold: #d7b56d;
    --gold-light: #f0d69a;
    --cream: #f5f2eb;
    --white: #ffffff;
    --text: #173d32;
    --muted: #6f7c76;

    background: var(--cream);
    color: var(--text);
    overflow: hidden;
}


/* =========================================================
   HERO BANNER
========================================================= */

.candidate-hero {
    position: relative;
    min-height: 420px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 72px 20px 58px;

    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(215,181,109,0.10),
            transparent 28%
        ),
        radial-gradient(
            circle at 10% 85%,
            rgba(255,255,255,0.035),
            transparent 28%
        ),
        linear-gradient(
            135deg,
            #062d26 0%,
            #0b4034 52%,
            #123f34 100%
        );

    overflow: hidden;
}


/* Hero decorative circles */

.candidate-hero::before {
    content: "";

    position: absolute;

    width: 430px;
    height: 430px;

    border: 1px solid rgba(215,181,109,0.12);

    border-radius: 50%;

    top: -260px;
    right: -90px;
}

.candidate-hero::after {
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    border: 1px solid rgba(255,255,255,0.05);

    border-radius: 50%;

    bottom: -220px;
    left: -100px;
}


/* Hero content */

.candidate-hero-inner {
    position: relative;

    z-index: 2;

    width: min(900px, 100%);

    margin: auto;

    text-align: center;
}


/* =========================================================
   HERO BADGE
========================================================= */

.candidate-hero-badge {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 8px;

    padding: 8px 16px;

    border-radius: 50px;

    border: 1px solid rgba(215,181,109,0.35);

    background: rgba(255,255,255,0.055);

    color: var(--gold-light);

    font-size: 10px;

    font-weight: 800;

    letter-spacing: 1.1px;

    text-transform: uppercase;

    margin-bottom: 24px;

    backdrop-filter: blur(8px);
}

.candidate-hero-badge i {
    color: var(--gold);

    font-size: 10px;
}

.candidate-hero-badge span {
    opacity: .5;
}


/* =========================================================
   HERO TITLE
========================================================= */

.candidate-hero-title {
    margin: 0 auto;

    max-width: 780px;

    color: #ffffff;

    font-family:
        "Playfair Display",
        Georgia,
        serif;

    font-size: clamp(34px, 4vw, 46px);

    line-height: 1.08;

    font-weight: 700;

    letter-spacing: -1px;
}

.candidate-hero-title span {
    display: block;

    color: var(--gold);

    margin-top: 2px;
}


/* =========================================================
   HERO DESCRIPTION
========================================================= */

.candidate-hero-description {
    max-width: 650px;

    margin: 18px auto 0;

    color: rgba(255,255,255,0.74);

    font-size: 13px;

    line-height: 1.7;

    font-weight: 500;
}


/* =========================================================
   HERO DIVIDER
========================================================= */

.candidate-hero-divider {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 12px;

    margin: 18px auto 0;
}

.candidate-hero-divider span {
    width: 48px;

    height: 1px;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(215,181,109,.75)
        );
}

.candidate-hero-divider span:last-child {
    background:
        linear-gradient(
            90deg,
            rgba(215,181,109,.75),
            transparent
        );
}

.candidate-hero-divider i {
    color: var(--gold);

    font-size: 8px;

    transform: rotate(45deg);
}


/* =========================================================
   MAIN CONTENT
========================================================= */

.candidate-content {
    width: min(1200px, 92%);

    margin: 0 auto;

    padding: 48px 0 65px;
}


/* =========================================================
   SECTION LABEL
========================================================= */

.candidate-section-label {
    text-align: center;

    margin-bottom: 25px;
}

.candidate-section-label span {
    display: inline-flex;

    align-items: center;

    gap: 10px;

    color: #b18b4a;

    font-size: 10px;

    font-weight: 900;

    letter-spacing: 1.8px;

    text-transform: uppercase;
}

.candidate-section-label span::before,
.candidate-section-label span::after {
    content: "";

    width: 32px;

    height: 1px;

    background: #d7b56d;
}


/* =========================================================
   CARDS GRID
========================================================= */

.candidate-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 18px;

    align-items: stretch;
}


/* =========================================================
   CARD
========================================================= */

.candidate-card {
    position: relative;

    min-height: 285px;

    padding: 30px 25px 26px;

    display: flex;

    flex-direction: column;

    align-items: center;

    text-align: center;

    background:
        linear-gradient(
            145deg,
            #ffffff 0%,
            #fbf8f1 100%
        );

    border: 1px solid rgba(24,71,53,0.10);

    border-radius: 17px;

    overflow: hidden;

    box-shadow:
        0 8px 25px rgba(24,71,53,0.055);

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;
}


/* Card top glow */

.candidate-card::before {
    content: "";

    position: absolute;

    width: 170px;
    height: 170px;

    border-radius: 50%;

    top: -100px;
    right: -80px;

    background: rgba(215,181,109,0.10);

    transition: .4s ease;
}


/* Bottom gold line */

.candidate-card::after {
    content: "";

    position: absolute;

    left: 15%;
    right: 15%;

    bottom: 0;

    height: 2px;

    background:
        linear-gradient(
            90deg,
            transparent,
            var(--gold),
            transparent
        );

    opacity: 0;

    transition: .3s ease;
}


/* Hover */

.candidate-card:hover {
    transform: translateY(-7px);

    border-color: rgba(215,181,109,.55);

    box-shadow:
        0 18px 40px rgba(24,71,53,.11);
}

.candidate-card:hover::before {
    transform: scale(1.35);
}

.candidate-card:hover::after {
    opacity: 1;
}


/* =========================================================
   CARD ICON
========================================================= */

.candidate-card-icon {
    position: relative;

    z-index: 2;

    width: 52px;
    height: 52px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background:
        linear-gradient(
            145deg,
            #184735,
            #0b3026
        );

    color: var(--gold);

    border: 1px solid rgba(215,181,109,.75);

    font-size: 17px;

    box-shadow:
        0 8px 20px rgba(24,71,53,.16);

    transition: .3s ease;
}

.candidate-card:hover .candidate-card-icon {
    transform: translateY(-3px);

    box-shadow:
        0 12px 25px rgba(24,71,53,.22);
}


/* =========================================================
   CARD LINE
========================================================= */

.candidate-card-line {
    position: relative;

    z-index: 2;

    width: 28px;

    height: 2px;

    margin: 14px 0 12px;

    background: var(--gold);

    border-radius: 50px;
}


/* =========================================================
   CARD TITLE
========================================================= */

.candidate-card h3 {
    position: relative;

    z-index: 2;

    margin: 0 0 9px;

    color: var(--green);

    font-family:
        "Playfair Display",
        Georgia,
        serif;

    font-size: 20px;

    line-height: 1.2;

    font-weight: 700;
}


/* =========================================================
   CARD TEXT
========================================================= */

.candidate-card p {
    position: relative;

    z-index: 2;

    max-width: 280px;

    margin: 0 auto 20px;

    color: var(--muted);

    font-size: 12px;

    line-height: 1.6;

    font-weight: 500;

    flex-grow: 1;
}


/* =========================================================
   CARD BUTTON
========================================================= */

.candidate-card-btn {
    position: relative;

    z-index: 2;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    padding: 9px 17px;

    min-width: 135px;

    border-radius: 50px;

    border: 1px solid rgba(24,71,53,.20);

    background: transparent;

    color: var(--green);

    text-decoration: none;

    font-size: 11px;

    font-weight: 800;

    transition: .3s ease;
}

.candidate-card-btn i {
    font-size: 9px;

    transition: .3s ease;
}

.candidate-card-btn:hover {
    background: var(--green);

    border-color: var(--green);

    color: #ffffff;

    transform: translateY(-2px);
}

.candidate-card-btn:hover i {
    transform: translateX(3px);
}


/* =========================================================
   FEATURED CARD
========================================================= */

.candidate-card.featured {
    background:
        linear-gradient(
            145deg,
            #0d4034,
            #072e27
        );

    border-color: var(--gold);

    transform: translateY(-8px);

    box-shadow:
        0 18px 40px rgba(24,71,53,.17);
}

.candidate-card.featured:hover {
    transform: translateY(-14px);
}


/* Featured icon */

.candidate-card.featured .candidate-card-icon {
    background: var(--gold);

    color: var(--green);

    border-color: var(--gold-light);
}


/* Featured text */

.candidate-card.featured h3 {
    color: #ffffff;
}

.candidate-card.featured p {
    color: rgba(255,255,255,.68);
}


/* Featured button */

.candidate-card.featured .candidate-card-btn {
    background: var(--gold);

    border-color: var(--gold);

    color: #12372d;
}

.candidate-card.featured .candidate-card-btn:hover {
    background: var(--gold-light);

    border-color: var(--gold-light);
}


/* =========================================================
   FEATURED BADGE
========================================================= */

.candidate-featured-label {
    position: absolute;

    top: 13px;
    left: 13px;

    z-index: 4;

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 9px;

    border-radius: 30px;

    background: var(--gold);

    color: #173d32;

    font-size: 8px;

    font-weight: 900;

    letter-spacing: 1px;
}

.candidate-featured-label i {
    font-size: 7px;
}


/* =========================================================
   TRUST ROW
========================================================= */

.candidate-trust {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    margin-top: 22px;

    padding: 17px 12px;

    background: rgba(255,255,255,.58);

    border: 1px solid rgba(24,71,53,.07);

    border-radius: 14px;
}

.candidate-trust-item {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    padding: 2px 15px;

    border-right: 1px solid rgba(24,71,53,.08);
}

.candidate-trust-item:last-child {
    border-right: none;
}

.candidate-trust-icon {
    width: 31px;
    height: 31px;

    flex-shrink: 0;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #ffffff;

    color: #b18b4a;

    border: 1px solid rgba(215,181,109,.45);

    font-size: 11px;
}

.candidate-trust-text {
    display: flex;

    flex-direction: column;

    text-align: left;
}

.candidate-trust-text strong {
    color: var(--green);

    font-size: 9px;

    font-weight: 800;
}

.candidate-trust-text small {
    color: #7a8580;

    font-size: 8px;

    margin-top: 2px;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1000px) {

    .candidate-hero {
        min-height: 390px;

        padding-top: 65px;
    }

    .candidate-grid {
        gap: 14px;
    }

    .candidate-card {
        padding-left: 18px;
        padding-right: 18px;
    }

    .candidate-trust {
        grid-template-columns: repeat(2, 1fr);

        gap: 12px;
    }

    .candidate-trust-item:nth-child(2) {
        border-right: none;
    }

    .candidate-trust-item {
        padding: 8px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .candidate-hero {
        min-height: 390px;

        padding:
            55px
            18px
            50px;
    }

    .candidate-hero-badge {
        font-size: 8px;

        padding: 7px 11px;

        letter-spacing: .7px;
    }

    .candidate-hero-title {
        font-size: 34px;

        line-height: 1.1;

        letter-spacing: -.6px;
    }

    .candidate-hero-description {
        font-size: 12px;

        max-width: 500px;
    }

    .candidate-content {
        width: min(94%, 520px);

        padding: 38px 0 45px;
    }

    .candidate-grid {
        grid-template-columns: 1fr;

        gap: 16px;
    }

    .candidate-card,
    .candidate-card.featured,
    .candidate-card.featured:hover {
        transform: none;
    }

    .candidate-card.featured {
        order: -1;
    }

    .candidate-trust {
        grid-template-columns: 1fr;

        padding: 8px 14px;
    }

    .candidate-trust-item,
    .candidate-trust-item:nth-child(2) {
        justify-content: flex-start;

        border-right: none;

        border-bottom:
            1px solid rgba(24,71,53,.08);

        padding: 13px 4px;
    }

    .candidate-trust-item:last-child {
        border-bottom: none;
    }
}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .candidate-hero {
        min-height: 365px;

        padding:
            48px
            15px
            42px;
    }

    .candidate-hero-title {
        font-size: 30px;
    }

    .candidate-hero-description {
        font-size: 11px;

        line-height: 1.65;
    }

    .candidate-section-label span {
        font-size: 8px;

        letter-spacing: 1.3px;
    }

    .candidate-card {
        min-height: 270px;

        padding: 28px 20px 24px;
    }

    .candidate-card h3 {
        font-size: 19px;
    }

    .candidate-card-icon {
        width: 50px;
        height: 50px;

        font-size: 16px;
    }
}

</style>


<!-- =========================================================
     CANDIDATES PAGE
========================================================= -->

<div class="candidate-page">


    <!-- =====================================================
         HERO / BANNER
    ====================================================== -->

    <section class="candidate-hero">

        <div class="candidate-hero-inner">

            <div class="candidate-hero-badge">

                <i class="fa-solid fa-circle"></i>

                Hospitality Recruitment Platform

                <span>•</span>

                Verified Employers

                <span>•</span>

                Premium Jobs

            </div>


            <h1 class="candidate-hero-title">

                Find the hospitality environment

                <span>
                    where you can truly perform.
                </span>

            </h1>


            <div class="candidate-hero-divider">

                <span></span>

                <i class="fa-solid fa-star"></i>

                <span></span>

            </div>


            <p class="candidate-hero-description">

                Build a confidential leadership profile you can edit anytime.
                Your honesty only ever helps your match — and nothing is
                shared without your approval.

            </p>

        </div>

    </section>



    <!-- =====================================================
         CARDS SECTION
    ====================================================== -->

    <section class="candidate-content">


        <div class="candidate-section-label">

            <span>
                Explore Your Candidate Journey
            </span>

        </div>


        <div class="candidate-grid">


            <!-- =================================================
                 CARD 1
            ================================================== -->

            <div class="candidate-card">

                <div class="candidate-card-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="candidate-card-line"></div>

                <h3>
                    Leadership Profile
                </h3>

                <p>
                    Six respectful steps; save drafts and edit
                    whenever you like.
                </p>

                <a href="#" class="candidate-card-btn">

                    Build profile

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- =================================================
                 CARD 2
            ================================================== -->

            <div class="candidate-card featured">

                <div class="candidate-featured-label">

                    <i class="fa-solid fa-star"></i>

                    FEATURED

                </div>


                <div class="candidate-card-icon">

                    <i class="fa-solid fa-bookmark"></i>

                </div>


                <div class="candidate-card-line"></div>


                <h3>
                    Achievement Evidence
                </h3>


                <p>
                    Show what you changed and the measurable result —
                    add over time.
                </p>


                <a href="#" class="candidate-card-btn">

                    Add achievements

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- =================================================
                 CARD 3
            ================================================== -->

            <div class="candidate-card">

                <div class="candidate-card-icon">

                    <i class="fa-solid fa-shield-halved"></i>

                </div>


                <div class="candidate-card-line"></div>


                <h3>
                    Privacy & Sharing
                </h3>


                <p>
                    Confidential mode, anonymous preview,
                    and approval-before-sharing.
                </p>


                <a href="#" class="candidate-card-btn">

                    Control sharing

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


        </div>



        <!-- =====================================================
             TRUST ROW
        ====================================================== -->

        <div class="candidate-trust">


            <div class="candidate-trust-item">

                <div class="candidate-trust-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="candidate-trust-text">

                    <strong>
                        Your Data. Your Control.
                    </strong>

                    <small>
                        Always in your hands.
                    </small>

                </div>

            </div>


            <div class="candidate-trust-item">

                <div class="candidate-trust-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div class="candidate-trust-text">

                    <strong>
                        No Unapproved Sharing.
                    </strong>

                    <small>
                        You decide who sees what.
                    </small>

                </div>

            </div>


            <div class="candidate-trust-item">

                <div class="candidate-trust-icon">
                    <i class="fa-solid fa-star"></i>
                </div>

                <div class="candidate-trust-text">

                    <strong>
                        Built for Hospitality Leaders.
                    </strong>

                    <small>
                        Designed for real impact.
                    </small>

                </div>

            </div>


            <div class="candidate-trust-item">

                <div class="candidate-trust-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>

                <div class="candidate-trust-text">

                    <strong>
                        Better Matches. Better Careers.
                    </strong>

                    <small>
                        Because honesty drives success.
                    </small>

                </div>

            </div>


        </div>


    </section>

</div>

@endsection