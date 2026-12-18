<footer class="innsight-footer">

    <style>
        /* =========================================================
           ENHANCED LUXURY FOOTER & DIRECT HUMAN CONTACT STYLING
        ========================================================= */
        .innsight-footer {
            position: relative;
            width: 100%;
            background: #103821;
            color: #fff;
            padding: 45px 50px 32px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, Arial, sans-serif;
            overflow: hidden;
            border-top: 1px solid rgba(215, 201, 141, 0.2);
        }

        .footer-wrapper {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* 1. TOP HUMAN CONNECTION & REACHABILITY BANNER */
        .footer-human-banner {
            background: linear-gradient(135deg, rgba(6, 35, 20, 0.96) 0%, rgba(12, 53, 31, 0.98) 100%);
            border: 1px solid rgba(215, 201, 141, 0.32);
            border-radius: 16px;
            padding: 26px 32px;
            margin-bottom: 45px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.22);
            position: relative;
            overflow: hidden;
        }

        .footer-human-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(215, 201, 141, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .footer-human-left {
            max-width: 620px;
            position: relative;
            z-index: 2;
        }

        .footer-human-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
            color: #d7c98d;
            background: rgba(215, 201, 141, 0.14);
            border: 1px solid rgba(215, 201, 141, 0.25);
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .footer-human-badge i {
            color: #d7c98d;
        }

        .footer-human-left h3 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 24px;
            font-weight: 700;
            color: #fff7dd;
            margin: 0 0 6px;
            line-height: 1.25;
            letter-spacing: 0.3px;
        }

        .footer-human-left p {
            font-size: 13.5px;
            color: #c4d7c2;
            margin: 0;
            line-height: 1.55;
        }

        .footer-human-right {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .footer-reach-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-family: Arial, sans-serif;
        }

        .footer-reach-btn i {
            font-size: 18px;
        }

        .footer-reach-btn div {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .footer-reach-btn small {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 600;
            line-height: 1.1;
            margin-bottom: 2px;
        }

        .footer-reach-btn strong {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        /* Call Button (Gold Accent) */
        .footer-reach-btn.btn-call {
            background: #d7c98d;
            color: #0b3d26;
            border: 1px solid #e2d59d;
            box-shadow: 0 4px 14px rgba(215, 201, 141, 0.25);
        }

        .footer-reach-btn.btn-call small {
            color: #3b4d3f;
        }

        .footer-reach-btn.btn-call:hover {
            background: #e8dc9e;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(215, 201, 141, 0.4);
        }

        /* WhatsApp Button (Green Accent) */
        .footer-reach-btn.btn-wa {
            background: #25D366;
            color: #ffffff;
            border: 1px solid #34e275;
            box-shadow: 0 4px 14px rgba(37, 211, 102, 0.25);
        }

        .footer-reach-btn.btn-wa small {
            color: rgba(255, 255, 255, 0.9);
        }

        .footer-reach-btn.btn-wa:hover {
            background: #20ba5a;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.4);
        }

        /* Email Button (Subtle Dark/Gold Outline) */
        .footer-reach-btn.btn-email {
            background: rgba(255, 255, 255, 0.07);
            color: #f2fff4;
            border: 1px solid rgba(215, 201, 141, 0.35);
        }

        .footer-reach-btn.btn-email small {
            color: #d7c98d;
        }

        .footer-reach-btn.btn-email:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: #d7c98d;
            transform: translateY(-2px);
        }

        /* 2. 5-COLUMN FOOTER GRID */
        .footer-container {
            display: grid;
            grid-template-columns: 1.45fr 0.85fr 1fr 1.15fr 0.95fr;
            gap: 42px;
            align-items: flex-start;
        }

        /* Brand Column */
        .footer-brand h2 {
            margin: 0 0 8px;
            font-size: 26px;
            line-height: 1.15;
            font-weight: 700;
            color: #fff7dd;
            font-family: 'Cormorant Garamond', Georgia, serif;
            letter-spacing: 0.3px;
        }

        .footer-brand h4 {
            margin: 0 0 14px;
            font-size: 12.5px;
            font-weight: 700;
            color: #d7c98d;
            font-family: Arial, sans-serif;
            letter-spacing: 0.2px;
            line-height: 1.35;
        }

        .footer-brand p.brand-tagline {
            margin: 0 0 16px;
            font-size: 13px;
            line-height: 1.6;
            color: #c4d7c2;
            text-align: left;
        }

        .footer-brand-contacts {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: rgba(0, 0, 0, 0.18);
            border: 1px solid rgba(215, 201, 141, 0.18);
            border-radius: 10px;
        }

        .f-contact-item {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #f2fff4;
            text-decoration: none;
            font-size: 12.5px;
            font-family: Arial, sans-serif;
            transition: color 0.2s ease;
        }

        .f-contact-item i {
            color: #d7c98d;
            font-size: 13px;
            width: 14px;
            text-align: center;
        }

        .f-contact-item:hover {
            color: #d7c98d;
        }

        .f-contact-item.static {
            color: #a9beaa;
            cursor: default;
        }

        .footer-brand p.brand-disclaimer {
            margin: 0;
            font-size: 11.5px;
            line-height: 1.6;
            color: #8fa792;
            text-align: left;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 12px;
        }

        /* Generic Footer Columns */
        .footer-col h5 {
            margin: 6px 0 20px;
            font-size: 10px;
            letter-spacing: 3.5px;
            color: #9eb49f;
            font-family: Arial, sans-serif;
            font-weight: 700;
            text-transform: uppercase;
        }

        .footer-col a {
            display: block;
            margin-bottom: 14px;
            color: #f2fff4;
            text-decoration: none;
            font-size: 13.5px;
            line-height: 1.35;
            font-family: Arial, sans-serif;
            transition: all 0.22s ease;
        }

        .footer-col a:hover {
            color: #d7c98d;
            padding-left: 4px;
        }

        /* Direct Connect Specific Column */
        .footer-col.direct-connect a {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
        }

        .footer-col.direct-connect a i {
            color: #d7c98d;
            font-size: 13px;
            width: 14px;
            text-align: center;
        }

        .direct-timing-badge {
            margin-top: 16px;
            padding: 8px 12px;
            background: rgba(215, 201, 141, 0.08);
            border-left: 2px solid #d7c98d;
            border-radius: 4px;
            font-size: 11.5px;
            color: #d7c98d;
            line-height: 1.45;
            font-family: Arial, sans-serif;
        }

        .direct-timing-badge i {
            margin-right: 5px;
        }

        .direct-response-note {
            margin-top: 8px;
            font-size: 11px;
            color: #8fa792;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .direct-response-note i {
            color: #25D366;
            font-size: 10px;
        }

        /* Official Column Social Links */
        .footer-social-block {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .footer-social-block h6 {
            margin: 0 0 12px;
            font-size: 9.5px;
            letter-spacing: 2px;
            color: #9eb49f;
            text-transform: uppercase;
            font-weight: 700;
        }

        .footer-social-block a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .footer-social-block a i {
            color: #d7c98d;
            font-size: 13px;
        }

        /* Bottom Copyright Strip */
        .footer-bottom-strip {
            margin-top: 40px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #8fa792;
            font-family: Arial, sans-serif;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-bottom-strip a {
            color: #b7c9b5;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-bottom-strip a:hover {
            color: #d7c98d;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1100px) {
            .footer-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 36px;
            }
            .footer-brand {
                grid-column: span 2;
            }
        }

        @media (max-width: 860px) {
            .footer-human-banner {
                flex-direction: column;
                align-items: flex-start;
                padding: 22px;
                gap: 20px;
            }
            .footer-human-right {
                width: 100%;
                justify-content: flex-start;
            }
            .footer-reach-btn {
                flex: 1 1 200px;
            }
        }

        @media (max-width: 600px) {
            .innsight-footer {
                padding: 35px 20px 25px;
            }
            .footer-container {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            .footer-brand {
                grid-column: span 1;
            }
            .footer-reach-btn {
                width: 100%;
                flex: 1 1 100%;
            }
            .footer-bottom-strip {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>

    <div class="footer-wrapper">

        <!-- =========================================================
             1. DIRECT HUMAN REACHABILITY & ADVISORY BANNER
             (Ensures hoteliers & investors know a real person is here)
        ========================================================= -->
        <div class="footer-human-banner">
            <div class="footer-human-left">
                <span class="footer-human-badge">
                    <i class="fa-solid fa-headset"></i> Direct Human Advisory · No Chatbots
                </span>
                <h3>Have a hotel project, land parcel, or subsidy query?</h3>
                <p>
                    Connect directly with our hospitality specialists. Whether evaluating feasibility, structuring a brand tie-up, or filing for MP Tourism Policy 2025 incentives — we are just a call or message away.
                </p>
            </div>
            <div class="footer-human-right">
                <a href="tel:+919876543210" class="footer-reach-btn btn-call" title="Call Direct Hospitality Desk">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <small>Call Direct Desk</small>
                        <strong>+91 98765 43210</strong>
                    </div>
                </a>

                <a href="https://wa.me/919876543210?text=Hi%20For%20The%20Hotelier%20Team%2C%20I%20have%20an%20inquiry%20regarding%20a%20hotel%20project." target="_blank" class="footer-reach-btn btn-wa" title="Instant Chat on WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                    <div>
                        <small>Instant Chat</small>
                        <strong>WhatsApp Desk</strong>
                    </div>
                </a>

                <a href="mailto:advisory@forthehotelier.com" class="footer-reach-btn btn-email" title="Send Direct Email Inquiry">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <small>Direct Email</small>
                        <strong>advisory@forthehotelier.com</strong>
                    </div>
                </a>
            </div>
        </div>

        <!-- =========================================================
             2. 5-COLUMN STRUCTURED FOOTER GRID
        ========================================================= -->
        <div class="footer-container">

            <!-- Column 1: Brand & Contact Identity -->
            <div class="footer-brand">
                <h2>For The Hotelier</h2>
                <h4>Hospitality Investment Advisory · MP Tourism Policy 2025</h4>
                <p class="brand-tagline">
                    A personalized hospitality advisory desk helping independent hotel owners, developers, and investors navigate project feasibility, brand affiliations, and state subsidies with end-to-end human support.
                </p>

                <!-- Direct Reach Micro-Bar -->
                <div class="footer-brand-contacts">
                    <a href="tel:+919876543210" class="f-contact-item" title="Click to call advisory desk">
                        <i class="fa-solid fa-phone"></i>
                        <span>+91 98765 43210 (Direct Desk)</span>
                    </a>
                    <a href="mailto:advisory@forthehotelier.com" class="f-contact-item" title="Click to email advisory desk">
                        <i class="fa-solid fa-envelope"></i>
                        <span>advisory@forthehotelier.com</span>
                    </a>
                    <div class="f-contact-item static">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Bhopal &amp; Indore, MP · Pan-India Advisory</span>
                    </div>
                </div>

                <!-- Statutory Disclaimer -->
                <p class="brand-disclaimer">
                    Indicative advisory platform. Not official government guidance. For discrepancies, Hindi version of the policy prevails. Verify with MP Tourism Department before filing.
                </p>
            </div>

            <!-- Column 2: Navigation -->
            <div class="footer-col">
                <h5>NAVIGATION</h5>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('viabilities') }}">Project Viability</a>
                <a href="{{ route('brand') }}">Brand Insights</a>
                <a href="{{ route('subsidyy') }}">Subsidy &amp; Policy</a>
                <a href="{{ route('projectplaning.vendor-planing') }}">Vendor Planning</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('contact') }}">Contact Us</a>
            </div>

            <!-- Column 3: Hospitality Marketplace -->
            <div class="footer-col">
                <h5>HOSPITALITY</h5>
                <a href="{{ route('frontend.property.marketplace') }}">Hotel Properties</a>
                <a href="{{ route('frontend.asset.marketplace') }}">Hospitality Assets</a>
                <a href="{{ route('frontend.job.marketplace') }}">Human Talent</a>
                <a href="{{ route('frontend.vendor.registration') }}">Vendor Registration</a>
                <a href="{{ route('login') }}">Property Registration</a>
                <a href="{{ route('login') }}">Asset Registration</a>
                <a href="{{ route('login') }}">Job Seeker Login</a>
                <a href="{{ route('login') }}">Recruiter Registration</a>
            </div>

            <!-- Column 4: Direct Connect (Human Reachability) -->
            <div class="footer-col direct-connect">
                <h5>DIRECT CONNECT</h5>
                <a href="tel:+919876543210">
                    <i class="fa-solid fa-phone"></i>
                    <span>+91 98765 43210</span>
                </a>
                <a href="https://wa.me/919876543210?text=Hi%20For%20The%20Hotelier%20Team%2C%20I%20have%20an%20inquiry%20regarding%20a%20hotel%20project." target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>WhatsApp Advisory</span>
                </a>
                <a href="mailto:advisory@forthehotelier.com">
                    <i class="fa-solid fa-envelope"></i>
                    <span>advisory@forthehotelier.com</span>
                </a>
                <a href="{{ route('contact') }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Book 1-on-1 Consultation</span>
                </a>

                <div class="direct-timing-badge">
                    <i class="fa-regular fa-clock"></i>
                    <strong>Desk Hours:</strong><br>
                    Mon – Sat: 9:00 AM – 7:00 PM IST
                </div>
                <div class="direct-response-note">
                    <i class="fa-solid fa-circle"></i>
                    <span>Advisors typically respond within 2 hours</span>
                </div>
            </div>

            <!-- Column 5: Official Sources & Social -->
            <div class="footer-col official">
                <h5>OFFICIAL SOURCES</h5>
                <a href="https://tourism.mp.gov.in/" target="_blank">
                    MP Tourism Board ↗
                </a>
                <a href="https://tourism.gov.in/" target="_blank">
                    Ministry of Tourism ↗
                </a>

                <div class="footer-social-block">
                    <h6>CONNECT WITH US</h6>
                    <a href="https://www.linkedin.com/" target="_blank">
                        <i class="fa-brands fa-linkedin-in"></i> LinkedIn ↗
                    </a>
                    <a href="https://www.instagram.com/" target="_blank">
                        <i class="fa-brands fa-instagram"></i> Instagram ↗
                    </a>
                </div>
            </div>

        </div>

        <!-- =========================================================
             3. BOTTOM STRIP
        ========================================================= -->
        <div class="footer-bottom-strip">
            <div>
                &copy; {{ date('Y') }} <strong>For The Hotelier</strong>. All rights reserved. Hospitality Intelligence &amp; Advisory.
            </div>
            <div>
                <a href="{{ route('about') }}">About Advisory</a> &middot;
                <a href="{{ route('contact') }}">Direct Desk</a> &middot;
                <a href="{{ route('subsidyy') }}">MP Tourism Policy 2025</a>
            </div>
        </div>

    </div>

</footer>