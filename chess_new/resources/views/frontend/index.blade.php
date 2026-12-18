<!DOCTYPE html><html lang="en">
<body>


<x-header />
'
        <div class="banner-pad"></div>
    <!-- welcome page -->
<section class="banner home_changes4 position-relative">
    <div id="chessImageCarousel" class="carousel slide" data-bs-ride="carousel">
 <style>
 
 
 /**/

/* Default (Desktop) */
/* Default (Desktop) */

.carousel-inner img {
    height: 500px;
    width: 100%;
    object-fit: cover;
    margin-top: -50px;
}

/* Mobile View */
@media (max-width: 768px) {
    .carousel-inner img {
        height:auto;          /* SAME HEIGHT for all images */
        width: 100%;
        /*object-fit: cover;      */
        margin-top: 0;          /* No extra spacing */
    }
    .carousel-inner {
    margin-top:-20px;
}
}

/* ========== Testimonials Section ========== */
/* ========== Testimonials Section ========== */
.testimonials {
  font-family: 'Montserrat', sans-serif;
  padding: 40px 20px;
  background: #f8f8f8;
  text-align: center;
  width: 100vw;
  margin-left: calc(-50vw + 50%);
  box-sizing: border-box;
  margin-bottom: -30px;
}

.testimonials .section-label {
  display: inline-block;
  background: #6b4e30;
  color: #fff;
  padding: 5px 12px;
  font-size: 12px;
  border-radius: 4px;
  margin-bottom: 10px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.testimonials h2 {
  font-size: 2.4rem;
  font-weight: 700;
  color: #3b2a18;
  text-transform: uppercase;
  margin-bottom: 10px;
  line-height: 1.2;
}

.testimonials p {
  font-size: 15px;
  color: #666;
  max-width: 600px;
  margin: 0 auto 40px;
}

/* ========== Slider Layout ========== */
.testimonial-slider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  position: relative;
}

.testimonial-slider button {
  background: #000;
  color: #fff;
  border: none;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}

.testimonial-slider button:hover {
  background: #6b4e30;
}

.testimonial-wrapper {
  display: flex;
  gap: 20px;
  overflow-x: auto;
  scroll-behavior: smooth;
  width: 60%;
  scrollbar-width: none;
  -ms-overflow-style: none;
}

.testimonial-wrapper::-webkit-scrollbar {
  display: none;
}

.testimonial-card {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 25px 20px;
  width: 420px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  flex-shrink: 0;
  text-align: left;
  transition: transform 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-5px);
}

.testimonial-card p {
  font-size: 14px;
  color: #444;
  margin-bottom: 15px;
}

.testimonial-user {
  display: flex;
  align-items: center;
  gap: 10px;
}

.testimonial-user img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
}

.testimonial-user .name {
  font-weight: 600;
  color: #333;
}

.testimonial-user .rating {
  color: #f5a623;
  font-size: 13px;
  margin-left: 5px;
}

/* ========== Responsive Design ========== */

/* Tablets */
@media (max-width: 1024px) {
  .testimonial-wrapper {
    width: 90%;
  }
  .testimonials h2 {
    font-size: 2rem;
  }
  .testimonials p {
    font-size: 14px;
  }
}

/* Mobile - Medium */
@media (max-width: 768px) {
  .testimonial-wrapper {
    width: 100%;
    gap: 15px;
  }
  .testimonial-card {
    width: 85%;
  }
  .testimonials h2 {
    font-size: 1.8rem;
  }
  .testimonials p {
    font-size: 13px;
  }
}

/* Mobile - Small */
@media (max-width: 600px) {
  .testimonial-slider {
    flex-direction: column;
    gap: 20px;
  }
  .testimonial-wrapper {
    flex-direction: row;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    justify-content: flex-start;
    width: 100%;
    padding-bottom: 10px;
  }
  .testimonial-card {
    width: 90%;
    scroll-snap-align: center;
    margin-right: 10px;
  }
  .testimonial-slider button {
    display: none;
  }
  .testimonials h2 {
    font-size: 1.5rem;
    margin-bottom: 8px;
  }
  .testimonials p {
    font-size: 12.5px;
    margin-bottom: 25px;
  }
}

/**/


.courses-new {
  background: #fef9f5;
 font-family: 'Montserrat', sans-serif;

}

.hdr-dline {
  font-size: 2rem;
  font-weight: 700;
  color: #333!important;
  position: relative;
}

.hdr-dline .ln1, .hdr-dline .ln2 {
  display: block;
  height: 3px;
  width: 50px;
  background:#eda233;
  margin: 5px auto;
  border-radius: 2px;
}

.crs-card {
  background: #fff;
  border-radius: 20px;
  padding: 30px 25px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
}

.crs-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.crs-title {
  font-size: 1.4rem;
  font-weight: 700;
  color: #eda233;
  margin-bottom: 20px;
  font-family: 'Montserrat', sans-serif;

}

.crs-list {
  list-style: none;
  padding: 0;
  margin: 0 0 20px 0;
  text-align: left;
  flex-grow: 1;
  font-family: 'Montserrat', sans-serif;

}


.crs-list li {
  padding: 6px 0;
  border-bottom: 1px dashed #eda233;
  font-size: 0.95rem;
  color: #555;
  font-family: 'Montserrat', sans-serif;

}

.crs-btn {
  display: inline-block;
  padding: 10px 20px;
  background:#eda233;
  color: #fff;
  font-weight: 600;
  border-radius: 50px;
  text-decoration: none;
  transition: all 0.3s ease;
}

.crs-btn:hover {
  background: #ff5a1f;
  transform: scale(1.05);
}

.crs-btn.disabled {
  background: #ccc;
  cursor: not-allowed;
}

@media(max-width: 991px) {
  .crs-card {
    margin: 0 auto;
  }
}


/**/

.chess-services-contrast {
  background: #fff9f0; /* ðŸ‘ˆ Light warm background */
  padding: 20px 20px;
  text-align: center;
font-family: 'Montserrat', sans-serif;

}

.chess-services-contrast h2 {
  font-size: 2.4rem;
  font-weight: 700;
  color: #3b2a18;
  text-transform: uppercase;
  margin-bottom: 10px;
}

.chess-services-contrast .subtext {
  font-size: 1.1rem;
  color: #5c4631;
  margin-bottom: 60px;
}

.service-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
}

.service-card {
  background: linear-gradient(135deg, #2b1d0e 0%, #3f2a18 100%); /* ðŸ‘ˆ Dark elegant gradient */
  border-radius: 15px;
  padding: 40px 25px;
  color: #fff;
  transition: all 0.4s ease;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,255,0.1);
}

.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}

.service-card i {
  font-size: 50px;
  color: #f5c16c; /* ðŸ‘‘ Golden tone for icons */
  margin-bottom: 20px;
}

.service-card h4 {
  font-size: 1.3rem;
  font-weight: 600;
  color: #ffdf9e; /* Light golden text */
  margin-bottom: 15px;
}

.service-card p {
  color: #f8f1e8;
  font-size: 0.95rem;
  line-height: 1.6;
}


/**/


/**/
/* ===== Founder Section ===== */
.founder-block {
  max-width: 980px !important;
  margin: 0 auto !important;
  padding: 18px 20px !important;
  text-align: center !important;
  box-sizing: border-box !important;
}

/* ===== Section Title ===== */
.section-title {
  font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  font-weight: 700 !important;
  margin: 0 !important;
  line-height: 1.05 !important;
  font-size: 40px !important;
  letter-spacing: -0.5px !important;
  color: #3b2a18; !important;
  text-transform: none !important;
  margin-bottom: 8px !important;
  -webkit-font-smoothing: antialiased !important;
}

/* ===== Founder Names ===== */
.founder-names {
  font-family: "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  font-weight: 500 !important;
  margin: 0 !important;
  line-height: 1.3 !important;
  font-size: 32px !important;
  color: #3b2a18; !important;
  opacity: 0.95 !important;
  letter-spacing: 0.2px !important;
}

/* ===== Decorative Line Under Title ===== */
.founder-block .section-title::after {
  content: "" !important;
  display: block !important;
  width: 72px !important;
  height: 3px !important;
  margin: 12px auto 6px !important;
  background: linear-gradient(90deg, #f97316, #ef4444) !important;
  border-radius: 2px !important;
  opacity: 0.95 !important;
}

/* ===== Mobile View ===== */
@media (max-width: 420px) {
  .founder-block {
    padding: 12px 14px !important;
  }

  .founder-block .section-title::after {
    width: 56px !important;
    margin-top: 10px !important;
    margin-bottom: 6px !important;
  }

  .section-title {
    font-size: 30px !important;
  }

  .founder-names {
    font-size: 15px !important;
  }
}

/* ===== Desktop View ===== */
@media (min-width: 1024px) {
  .founder-block {
    padding: 30px 24px !important;
  }

  .founder-names {
    font-size: 18px !important;
  }

  .section-title {
    font-size: 40px !important;
  }
}


/**/
/* ===== Founder Description (PT Sans) ===== */
.founder-description {
  font-family: "PT Sans", "Roboto", sans-serif !important;
  font-weight: 400 !important;
  color: #4b5563 !important;
  line-height: 1.6 !important;
  margin: 12px auto 0 !important;
  font-size: 21px !important;
  max-width: 800px !important;
  opacity: 0.9 !important;
  text-align:justify;
}

/**/
/* ===== Global Section Styling (No Top/Bottom Space) ===== */
.about-area.home_changes9 {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    font-family: 'Roboto', sans-serif;
    background-color: #f9f9f9;
    position: relative;
}

/* ===== About Box Styling ===== */
.about-area.home_changes9 .abt-box {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    padding-top: 20px;
    padding-bottom: 20px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

/* ===== Text Column Styling ===== */
.about-area.home_changes9 .abt-txt {
    padding: 30px;
}

.about-area.home_changes9 h2,
.about-area.home_changes9 h3 {
    font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
    line-height: 1.05 !important;
    font-size: 40px !important;
    letter-spacing: -0.5px !important;
    color: #3b2a18 !important;
    text-transform: none !important;
    margin-bottom: 8px !important;
    -webkit-font-smoothing: antialiased !important;
}

.about-area.home_changes9 p {
    font-family: 'PT Sans', sans-serif !important;
    font-size: 16px;
    color: #374151;
    line-height: 1.8;
    margin-bottom: 15px;
    text-align: justify;
}

/* ===== List Styling ===== */
.about-area.home_changes9 ul {
    padding-left: 25px;
    margin-bottom: 20px;
}

.about-area.home_changes9 ul li {
    margin-bottom: 20px;
}

.about-area.home_changes9 .abt-seo2 {
    font-weight: 600;
    font-size: 18px;
    color: #1e293b;
    margin-bottom: 5px;
}

.about-area.home_changes9 .inst-h6 {
    font-size: 15px;
    font-weight: 400;
    color: #4b5563;
    line-height: 1.6;
}

/* ===== Image Styling ===== */
.about-area.home_changes9 .abt1-img,
.about-area.home_changes9 .abt2-img,
.about-area.home_changes9 .abt4-img {
    max-width: 700px;
    width: 100%;
    height: auto;
}

.about-area.home_changes9 img {
    width: 98%;
    height: 550px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    display: block;
    margin: 0 auto;
}

/* ===== Animations ===== */
.about-area.home_changes9 .animated {
    animation-duration: 1.5s;
    animation-fill-mode: both;
}

/* ===== Responsive Styling (Perfect Mobile View) ===== */
@media (max-width: 991px) {
    .about-area.home_changes9 .abt-box {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center;
        padding-top: 25px;
        padding-bottom: 25px;
        text-align: center;
    }

    .about-area.home_changes9 .abt-txt {
        padding: 15px 20px;
        text-align: center;
    }

    /* ===== Headings smaller and centered ===== */
    .about-area.home_changes9 h2,
    .about-area.home_changes9 h3 {
        font-size: 22px !important;
        text-align: center !important;
        line-height: 1.2 !important;
        margin-bottom: 10px !important;
    }

    /* ===== Paragraph and small text styling ===== */
    .about-area.home_changes9 p,
    .about-area.home_changes9 .inst-h6 {
        font-size: 14.5px;
        text-align: justify;
        line-height: 1.7;
    }

    /* ===== Image Full Width, Centered with 10px Gap ===== */
    .about-area.home_changes9 .abt1-img,
    .about-area.home_changes9 .abt2-img,
    .about-area.home_changes9 .abt4-img,
    .about-area.home_changes9 img {
        max-width: 100%;
        width: calc(100% - 20px);
        margin: 15px 10px 0 10px !important;
        height: auto;
        border-radius: 12px;
        display: block;
        object-fit: cover;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    /* ===== Force center alignment even for left-side images ===== */
    .about-area.home_changes9 .abt1-img,
    .about-area.home_changes9 .abt-box img {
        display: block;
        margin-left: auto !important;
        margin-right: auto !important;
    }
}


/**/
/* === Success Story Image Full Width Fix (Mobile) === */
@media (max-width: 768px) {
  .abt-sec4 .col-lg-6.col-md-12 {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    
  }

  .abt-sec4 .abt4-img {
    width: 100% !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    padding-left: 50px !important; /* left gap as requested */
    box-sizing: border-box !important;
  }

  .abt-sec4 .abt4-img img {
    width: 100% !important;        /* makes image full width */
    max-width: 100% !important;    /* prevents overflow */
    height: auto !important;       /* keeps image ratio */
    display: block !important;
    margin: 0 auto !important;
  }

  /* optional: spacing between text and image */
  .abt-sec4 .abt-txt {
    text-align: justify !important;
    margin-bottom: 20px !important;
  }
}

/**/

@media (max-width: 768px) {
  .banner1-img {
    height: 150px !important;
    object-fit: cover;
  }
}


</style>

<div class="carousel-inner">

    <!-- Slide 1 -->
<div class="carousel-item active">
    <img src="{{ asset('frontend/images/banners/b1.jpg') }}" 
         class="d-block w-100 banner1-img" 
         alt="chessbrainz" loading="lazy">
</div>

    <!-- Slide 2 -->
    <div class="carousel-item">
        <img src="{{ asset('frontend/images/banners/banner-new3.jpg') }}" class="d-block w-100  banner1-img" alt="chess-piece" loading="lazy">
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
        <img src="{{ asset('frontend/images/banners/banner-new.jpg') }}" class="d-block w-100 banner1-img" alt="chess-piece" loading="lazy">
    </div>
</div>


        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#chessImageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#chessImageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

        <!-- Optional Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#chessImageCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#chessImageCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#chessImageCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
    </div>
</section>

<!---->
   <section class="founder-section py-5 position-relative">
    <div class="container container-custom">
        <div class="row align-items-center">
            <!-- Text Content -->
            <div class="col-lg-7 col-md-12">
                <div class="founder-text wow fadeInLeft slow go">
             <h2 class="section-title">Founder &amp; Co-Founder</h2>
  <h5 class="founder-names">Mrs. Malti Damele & Mr. KalKa  Prasad Damele</h5>
                    <div class="description-wrapper">
                        <p class="founder-description">
                       Veerangna Chess Academy was founded by Mrs. Malti Damele and Mr. Kalka Prasad Damele with a shared vision to promote chess as a tool for intellectual growth and excellence. Rooted in the Damele family’s rich chess heritage, the academy aims to provide structured, affordable, and quality chess education. Their mission is to nurture young minds, build confidence, and inspire a new generation of strategic thinkers.
                        </p>
                    </div>
              
                </div>
            </div>

            <!-- Image -->
            <div class="col-lg-5 col-md-12 position-relative wow fadeInRight slow go">
                <div class="founder-image">
                    <img src="{{ asset('frontend/images/fo&co.jpeg') }}" alt="Founders" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
<!---->
            <!-- CHESS ACADEMY SERVICES SECTION (Light BG + Dark Cards) -->
<section class="chess-services-contrast">
  <div class="container">
    <h2>Our Chess Services</h2>
    <p class="subtext">Advance your skills with expert guidance and real-world training programs</p>

    <div class="service-grid">
      <div class="service-card">
        <i class="fa-solid fa-chess-king"></i>
        <h4>Professional Coaching</h4>
        <p>Personalized chess coaching from certified experts focusing on tactics, endgames, and strategy.</p>
      </div>

      <div class="service-card">
        <i class="fa-solid fa-chess-knight"></i>
        <h4>Online Training</h4>
        <p>Join live online training sessions, interactive game analysis, and digital chess practice rooms.</p>
      </div>

      <div class="service-card">
        <i class="fa-solid fa-chess-board"></i>
        <h4>Chess Tournaments</h4>
        <p>Participate in academy-level tournaments to improve your competitive experience.</p>
      </div>

      <div class="service-card">
        <i class="fa-solid fa-chess-pawn"></i>
        <h4>Beginner Programs</h4>
        <p>Structured beginner-friendly programs for kids  to learn the fundamentals of chess.</p>
      </div>
    </div>
  </div>
</section>

<!--  <section class="veerangna-benefits py-5">-->
<!--  <div class="container">-->
<!--    <div class="text-center mb-5">-->
<!--      <h2 class="fw-bold title-main">Veerangna Chess Academy</h2>-->
<!--      <p class="text-muted mt-3">Empowering young minds to think smarter, play sharper, and grow stronger through chess.</p>-->
<!--    </div>-->

<!--    <div class="row g-4">-->
      
<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon1.png')}}" alt="Weekly Tournaments" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">Weekly Tournaments</h5>-->
<!--          <p class="text-muted small">Compete regularly and grow your game in a fun, challenging environment.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.2s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon2.png')}}" alt="Interactive Platform" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">Interactive Platform</h5>-->
<!--          <p class="text-muted small">Engage with personalized online tools for real-time chess practice.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon3.png')}}" alt="Certificate" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">Certificate by Founder</h5>-->
<!--          <p class="text-muted small">Receive official recognition for your chess journey and milestones.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.4s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon4.png')}}" alt="AI Analysis" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">AI Game Analysis</h5>-->
<!--          <p class="text-muted small">Get AI-powered feedback and reports to enhance strategic thinking.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon6.png')}}" alt="Mentorship" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">Expert Mentorship</h5>-->
<!--          <p class="text-muted small">Learn from experienced coaches and receive personal guidance.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--      <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s">-->
<!--        <div class="benefit-card text-center p-4 h-100">-->
<!--          <div class="icon-wrapper mb-3">-->
<!--            <img src="{{ asset('frontend/images/sec1-icon3.png')}}" alt="Affiliation" class="benefit-icon">-->
<!--          </div>-->
<!--          <h5 class="fw-semibold">Affiliated & Recognized</h5>-->
<!--          <p class="text-muted small">We’re proud to be connected with top chess organizations globally.</p>-->
<!--        </div>-->
<!--      </div>-->

<!--    </div>-->

    <!--<div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.8s">-->
    <!--  <img src="{{ asset('frontend/images/why-choose.jpeg')}}" alt="chessbrainz" class="rounded-4 shadow-lg img-fluid academy-img">-->
    <!--</div>-->
<!--  </div>-->
<!--</section>-->

<style>


/**/

/* ====== Happy Parents Section ====== */
.HappyParents.parent-sec {
  padding: 20px 20px;
  /*background: #fff8f2;*/
  text-align: center;
  font-family: "League Spartan",  system-ui, -apple-system,  sans-serif !important;

}

.HappyParents.parent-sec h2 {
  font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  font-weight: 700 !important;
  margin: 0 !important;
  line-height: 1.05 !important;
  font-size: 40px !important;
  letter-spacing: -0.5px !important;
  color: #3b2a18; !important;
  text-transform: none !important;
  margin-bottom: 8px !important;
  -webkit-font-smoothing: antialiased !important;
}

.border_one,
.border_two {
  height: 3px;
  width: 100px;
  margin: 0 auto;
  border-radius: 3px;
  background: linear-gradient(90deg, #d89a2c, #b67419);
}

.border_two {
  width: 60px;
  margin-top: 6px;
}

.owl-recent .item {
  display: flex;
  justify-content: center;
  align-items: stretch;
}

.card_main2 {
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
  padding: 3px 30px;
  max-width: 750px;
  margin: 0 auto;
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.card_main2:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 35px rgba(0, 0, 0, 0.12);
}

.slider_image {
  width: 110px;
  height: 110px;
  margin: 0 auto 25px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid #f6c56e;
  background: #fffaf2;
  display: flex;
  justify-content: center;
  align-items: center;
}

.slider_image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

blockquote {
  font-style: italic;
  line-height: 1.7;
  font-size: 16px;
  color: #4e3b12;
  margin: 0 auto 20px;
  max-width: 650px;
  position: relative;
}

blockquote::before {
  content: "“";
  font-size: 40px;
  color: #d89a2c;
  position: absolute;
  left: -10px;
  top: -10px;
  opacity: 0.4;
}

blockquote::after {
  content: "”";
  font-size: 40px;
  color: #d89a2c;
  position: absolute;
  right: -10px;
  bottom: -10px;
  opacity: 0.4;
}

.author {
  color: #b67419;
  font-weight: 600;
  margin-top: 20px;
  font-size: 17px;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
  .HappyParents.parent-sec {
    padding: 0px 15px;
  }

  .HappyParents.parent-sec h2 {
    font-size: 26px;
  }

  .card_main2 {
    padding: 25px 20px;
  }

  blockquote {
    font-size: 15px;
  }

  .author {
    font-size: 15px;
  }
}


/**/

.introduce-kid-new {
    position: relative;
    background: #f7f9ff;
    overflow: hidden;
}

.section-title-new {
  font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  font-weight: 700 !important;
  margin: 0 !important;
  line-height: 1.05 !important;
  font-size: 40px !important;
  letter-spacing: -0.5px !important;
  color: #3b2a18; !important;
  text-transform: none !important;
  margin-bottom: 8px !important;
  -webkit-font-smoothing: antialiased !important;
}

.section-title-new .highlight-new {
    color: #333;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #555;
}

.image-wrapper-new {
    position: relative;
    overflow: visible;
}
.introduce-kid-new .row {
    margin-top: 0;
}

.image-wrapper-new {
    position: relative;
    overflow: hidden;
    height: 400px; /* desired height */
    border-radius: 20px;
    margin-top: 0; /* remove extra top spacing */
}


.image-wrapper-new img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures the image covers the container */
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.08);
    transition: transform 0.5s ease;
}

.image-wrapper-new img:hover {
    transform: scale(1.05);
}

.floating-badge {
    position: absolute;
    top: -15px;
    left: -15px;
    background: #eda233;
    color: #fff;
    padding: 15px 18px;
    border-radius: 50%;
    font-size: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.feature-card-new {
    background: #fff;
    border-radius: 20px;
    padding: 30px 25px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.08);
}

.feature-item {
    gap: 15px;
}

.icon-circle {
    width: 60px;
    height: 60px;
    background: #eda233;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.icon-circle img {
    width: 30px;
    height: 30px;
}

.feature-text h5 {
    font-size: 1.1rem;
    color: #333;
    font-weight: 500;
}

.feature-text h5 span {
    font-weight: 700;
    color: #eda233;
}




/**/

/* Section Styling */
.founder-section {
    background: linear-gradient(135deg, #fdfbfb, #ebedee);
    position: relative;
    overflow: hidden;
}

.founder-text {
    padding-right: 30px;
    overflow: hidden;
}

/* Animated width reveal */
.description-wrapper {
    overflow: hidden;
}

.founder-description {
    display: inline-block;
    font-family: 'Roboto', sans-serif;
    font-size: 16px;
    color: #555;
    line-height: 1.7;
    width: 0;
    animation: expandWidth 1.5s forwards ease-in-out;
    animation-delay: 0.5s;
}

@keyframes expandWidth {
    from { width: 0; opacity: 0; }
    to { width: 100%; opacity: 1; }
}

/* Typography */
.section-title {
    font-family: 'Roboto', sans-serif;
    font-size: 38px;
    font-weight: 700;
    color: #333 !important;
    margin-bottom: 15px;
}

.founder-names {
    font-family: 'Roboto', sans-serif;
    font-size: 22px;
    font-weight: 500;
    color: #333;
    margin-bottom: 25px;
}

/* Social Icons */
.social-icons li {
    list-style: none;
    margin-right: 15px;
}

.social-icons li a {
    display: inline-block;
    width: 45px;
    height: 45px;
    background: #eee;
    color: #333;
    border-radius: 50%;
    text-align: center;
    line-height: 45px;
    transition: all 0.3s ease;
    font-size: 18px;
}

.social-icons li a.instagram:hover {
    background: #e4405f;
    color: #fff;
}

.social-icons li a.linkedin:hover {
    background: #0e76a8;
    color: #fff;
}

/* Image Styling */
.founder-image img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    transition: transform 0.6s ease;
}

.founder-image img:hover {
    transform: scale(1.08) rotate(-1deg);
}

/* Responsive */
@media (max-width: 991px) {
    .founder-text {
        padding-right: 0;
        text-align: center;
        margin-bottom: 30px;
    }
    .social-icons {
        justify-content: center;
    }
}




/**/
/* ---------- Base Section ---------- */
.why-veerangna-pro {
  background: linear-gradient(135deg, #0b0514, #1e0d2d);
  color: #fff;
  padding: 120px 0;
  position: relative;
  overflow: hidden;
  font-family: 'Roboto', sans-serif;
}

/* ---------- Title ---------- */
.why-title {
    font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
    line-height: 1.05 !important;
    font-size: 40px !important;
    letter-spacing: -0.5px !important;
    /*color: #3b2a18 !important;*/
    text-transform: none !important;
    margin-bottom: 8px !important;
    -webkit-font-smoothing: antialiased !important;
  color: #ffce54;

}
.why-title span {
  color: #ffce54;
  position: relative;
  
      font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
    line-height: 1.05 !important;
    font-size: 40px !important;
    letter-spacing: -0.5px !important;
    /*color: #3b2a18 !important;*/
    text-transform: none !important;
    margin-bottom: 8px !important;
    -webkit-font-smoothing: antialiased !important;
}
.why-title span::after {
  content: '';
  width: 50%;
  height: 3px;
  background: linear-gradient(90deg, #b91d73, #ffce54);
  position: absolute;
  bottom: -5px;
  left: 0;
  border-radius: 2px;
  animation: lineGlow 2s infinite alternate;
}

/* ---------- Intro Text ---------- */
.why-intro {
  color: #ccc;
  font-size: 17px;
  line-height: 1.7;
  margin-bottom: 40px;
}

/* ---------- Features List ---------- */
.why-features {
  list-style: none;
  margin: 0;
  padding: 0;
}
.why-features li {
  display: flex;
  align-items: flex-start;
  margin-bottom: 30px;
  background: rgba(255, 255, 255, 0.05);
  padding: 18px 20px;
  border-radius: 14px;
  backdrop-filter: blur(6px);
  box-shadow: 0 0 15px rgba(255, 206, 84, 0.05);
  transition: all 0.4s ease;
  border-left: 3px solid transparent;
  position: relative;
}
.why-features li:hover {
  transform: translateX(10px);
  border-left: 3px solid #ffce54;
  box-shadow: 0 0 25px rgba(255, 206, 84, 0.3);
  background: rgba(255, 255, 255, 0.08);
}

/* ---------- Icons ---------- */
.why-icon {
  background: linear-gradient(135deg, #b91d73, #ffce54);
  color: #fff;
  font-size: 22px;
  width: 52px;
  height: 52px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  margin-right: 15px;
  flex-shrink: 0;
  box-shadow: 0 4px 15px rgba(185, 29, 115, 0.3);
  animation: pulseGlow 3s infinite ease-in-out;
}

/* ---------- Texts ---------- */
.why-features h5 {
  font-size: 18px;
   font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
  color: #ffce54;
  margin-bottom: 5px;
}
.why-features p {
  font-size: 15px;
  color: #ccc;
  line-height: 1.6;
  
}

/* ---------- Image Area ---------- */
.why-image-wrapper {
  position: relative;
  text-align: center;
}
.why-main-img {
  max-width: 100%;
  border-radius: 20px;
  z-index: 2;
  position: relative;
  box-shadow: 0 12px 40px rgba(255, 206, 84, 0.1);
  animation: floatImg 5s ease-in-out infinite alternate;
}

/* ---------- Glowing Orbs ---------- */
.orb, .orb2 {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.4;
}
.orb {
  width: 220px;
  height: 220px;
  background: #b91d73;
  top: -30px;
  right: -40px;
  animation: floatOrb 6s infinite alternate ease-in-out;
}
.orb2 {
  width: 160px;
  height: 160px;
  background: #ffce54;
  bottom: -20px;
  left: -30px;
  animation: floatOrb2 8s infinite alternate ease-in-out;
}

/* ---------- Keyframes ---------- */
@keyframes floatImg {
  from { transform: translateY(0); }
  to { transform: translateY(-20px); }
}
@keyframes pulseGlow {
  0%, 100% { box-shadow: 0 0 15px rgba(255, 206, 84, 0.3); }
  50% { box-shadow: 0 0 35px rgba(255, 206, 84, 0.6); }
}
@keyframes lineGlow {
  0% { width: 40%; opacity: 0.6; }
  100% { width: 60%; opacity: 1; }
}
@keyframes floatOrb {
  from { transform: translateY(0); opacity: 0.3; }
  to { transform: translateY(-30px); opacity: 0.5; }
}
@keyframes floatOrb2 {
  from { transform: translateY(0); opacity: 0.4; }
  to { transform: translateY(20px); opacity: 0.6; }
}

/* ---------- Responsive ---------- */
@media (max-width: 991px) {
  .why-veerangna-pro {
    padding: 80px 20px;
    text-align: center;
  }
  .why-title {
    font-size: 28px;
  }
  .why-features li {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .why-icon {
    margin-bottom: 10px;
  }
  .why-main-img {
    margin-top: 40px;
  }
}


/**/
/* ====== Section Title (for hdr-dline) ====== */
.hdr-dline {
  font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  font-weight: 700 !important;
  color: #111827 !important;
  font-size: 40px !important;
  letter-spacing: 1px !important;
  text-align: center !important;
  margin: 0 auto 20px !important;
  position: relative !important;
  display: block !important;  /* 👈 changed to block for full centering */
  -webkit-font-smoothing: antialiased !important;
  text-transform: uppercase !important; /* 👈 All letters capital */
  width: 100% !important; /* 👈 ensures full-width center alignment */
}



/* ===== Mobile View ===== */
@media (max-width: 480px) {
  .hdr-dline {
    font-size: 28px !important;
    letter-spacing: 0.5px !important;
  }

  .hdr-dline::after {
    width: 60px !important;
    height: 2.5px !important;
  }
}

/* ===== Desktop View ===== */
@media (min-width: 1024px) {
  .hdr-dline {
    font-size: 40px !important;
  }

  .hdr-dline::after {
    width: 90px !important;
  }
}

</style>



  
  
<section class="courses-new position-relative">
  <div class="container container-custom">
    <h3 class="hdr-dline wow fadeInUp slow go text-center mb-5" data-id="7">OUR COURSES
      <span class="ln1"></span>
      <span class="ln2"></span>
    </h3>

    <div class="crs-inner row g-4 justify-content-center">

      <!-- Novice Level -->
      <div class="col-md-6 col-lg-3">
        <div class="crs-card wow slideInUp slow go">
          <h4 class="crs-title">Novice Level</h4>
          <ul class="crs-list">
            <li>3 Month Course</li>
            <li>24 Live  Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>Fee: Rs. 1650 /Month OR Rs. 4500 for 3 Months</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Beginner Level -->
      <div class="col-md-6 col-lg-3">
        <div class="crs-card wow slideInUp slow go">
          <h4 class="crs-title">Beginner Level</h4>
          <ul class="crs-list">
            <li>4 Month Course</li>
            <li>32 Live Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>16 Tournaments (Every Sunday)</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>Fee: Rs. 1650 /Month OR Rs.6000 for 4 Months</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Intermediate Level -->
      <div class="col-md-6 col-lg-3">
        <div class="crs-card wow slideInUp slow go">
          <h4 class="crs-title">Intermediate Level</h4>
          <ul class="crs-list">
            <li>5 Month Course</li>
            <li>40  Live Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>20 Tournaments (Every Sunday)</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>Fee: Rs. 2100/Month OR Rs. 9000 for 5 Months</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Advanced Level -->
      <div class="col-md-6 col-lg-3">
        <div class="crs-card wow slideInUp slow go">
          <h4 class="crs-title">Advanced Level</h4>
          <ul class="crs-list">
            <li>Coming Soon…</li>
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn disabled">Enroll Soon</a>
        </div>
      </div>

    </div>
  </div>
</section>
      
      
      
<!--<section class="introduce-kid-new position-relative py-5">-->
<!--    <div class="container container-custom">-->
        <!-- Section Header -->
<!--        <div class="text-center mb-5">-->
<!--            <h2 class="section-title-new wow fadeInUp" data-wow-delay="0.2s">-->
<!--                Introduce your kid to the <span class="highlight-new">global chess community</span>-->
<!--            </h2>-->
<!--            <p class="section-subtitle wow fadeInUp" data-wow-delay="0.3s">-->
<!--                Fun, learning, and international exposure — all in one place!-->
<!--            </p>-->
<!--        </div>-->

<!--        <div class="row align-items-center">-->
            <!-- Left Image -->
<!--            <div class="col-lg-6 mb-4 mb-lg-0 wow fadeInLeft" data-wow-delay="0.4s">-->
<!--                <div class="image-wrapper-new position-relative">-->
<!--                    <img src="{{asset('frontend/images/hom.jpeg')}}" alt="chessbrainz" class="img-fluid rounded shadow-lg">-->
<!--                    <span class="floating-badge">🌍</span>-->
<!--                </div>-->
<!--            </div>-->

      <!-- Right Features -->
<!--<div class="col-lg-6 wow fadeInRight" data-wow-delay="0.5s">-->

    <!-- Feature 1 -->
<!--    <div class="feature-item d-flex align-items-start mb-4">-->
<!--        <div class="icon-circle">-->
<!--            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Peer Learning Icon">-->
<!--        </div>-->
<!--        <div class="feature-text">-->
<!--            <h5>Peer learning during <span>weekly community sessions</span>.</h5>-->
<!--        </div>-->
<!--    </div>-->

    <!-- Feature 2 -->
<!--    <div class="feature-item d-flex align-items-start mb-4">-->
<!--        <div class="icon-circle">-->
<!--            <img src="https://cdn-icons-png.flaticon.com/512/2331/2331970.png" alt="Friendship Icon">-->
<!--        </div>-->
<!--        <div class="feature-text">-->
<!--            <h5>Interact and <span>develop friendships</span> with kids from different countries.</h5>-->
<!--        </div>-->
<!--    </div>-->

    <!-- Feature 3 -->
<!--    <div class="feature-item d-flex align-items-start mb-4">-->
<!--        <div class="icon-circle">-->
<!--            <img src="https://cdn-icons-png.flaticon.com/512/3209/3209990.png" alt="Competition Icon">-->
<!--        </div>-->
<!--        <div class="feature-text">-->
<!--            <h5>Build a competitive spirit with <span>weekly practice tournaments</span>.</h5>-->
<!--        </div>-->
<!--    </div>-->

    <!-- Feature 4 -->
<!--    <div class="feature-item d-flex align-items-start mb-4">-->
<!--        <div class="icon-circle">-->
<!--            <img src="https://cdn-icons-png.flaticon.com/512/2721/2721292.png" alt="Creative Problem Solving Icon">-->
<!--        </div>-->
<!--        <div class="feature-text">-->
<!--            <h5>Enhance <span>creative problem-solving</span> through engaging challenges.</h5>-->
<!--        </div>-->
<!--    </div>-->

    <!-- Feature 5 -->
<!--    <div class="feature-item d-flex align-items-start">-->
<!--        <div class="icon-circle">-->
<!--            <img src="https://cdn-icons-png.flaticon.com/512/4479/4479673.png" alt="Confidence Icon">-->
<!--        </div>-->
<!--        <div class="feature-text">-->
<!--            <h5>Improve <span>confidence and communication</span> in every session.</h5>-->
<!--        </div>-->
<!--    </div>-->

<!--</div>-->

<!--        </div>-->
<!--    </div>-->
<!--</section>-->



    <!--<div class="container-fluid OurPride perspective mt-lg-5 pb-lg-2 pt-lg-5 pt-md-5 pb-5  home_changes8">-->
    <!--    <h2 class="fsz wow fadeInUp slow go" data-id="12">Why Chess For Kids</h2>-->
    <!--    <div class="border_one"></div>-->
    <!--    <div class="border_two mt-2"></div>-->
    <!--</div>-->
    <!--<div class="container-fluid Why mt-lg-5 Why_bgImage mmhy home_changes10">-->
    <!--            <span class="for_nshadow_01"><img src="{{ asset('frontend/images/shadoww.png')}}" alt="chessbrainz" class="" loading="lazy"></span> -->
    <!--            <span class="for_nshadow_02"><img src="{{ asset('frontend/images/shadoww2.png')}}" alt="chessbrainz" class="" loading="lazy"></span> -->
    <!--    <div class="pt-lg-5 p-0 overflow-hidden">-->
    <!--    <div class="row">-->
    <!--        <div class="col-lg-12 p-0">-->
    <!--            <div class="row">-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262419.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Develops Perspective-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262461.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Boosts Planning Skills-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262508.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Improves Academic Grades-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262553.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Improves Memory-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262592.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Elevates Creativity-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1692262634.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Increases Self-Awareness-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                    <div class="col-lg-3 col-md-3 col-6 mt-4 mt-lg-0 mt-md-5 text-center">-->
    <!--                 <img src="{{ asset('frontend/images/1749126690.png')}}" class="mb-lg-3 mb-md-3 mb-3 image_main" alt="" loading="lazy">-->
    <!--                <p class="mt-2">-->
    <!--                 <img src="{{ asset('frontend/images/icon.png')}}" class="me-2 icon_image" alt="chessbrainz" loading="lazy">-->
    <!--                 Deepens Focus-->
    <!--                </p>-->
    <!--                </div>-->
    <!--                                </div>-->
    <!--        </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="home_changes11">-->
    <!--        <img src="{{ asset('frontend/images/new_pic_add08.png')}}" class="chess_image w-100 img-fluid wow zoomInRight slow go" alt="chessbrainz" loading="lazy">-->
    <!--    </div>-->
    <!--</div>-->
<section class="about-area home_changes9">
    <div class="container-fluid">

        <!-- Section 1 -->
        <div class="abt-box abt-sec1">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="abt-txt">
                        <h2>LEARN FROM BEST CHESS ACADEMY </h2>
                        <p>You need to learn the art of playing chess, and when you learn from the experts, there is no going back.</p>
                        <p>Veerangna Chess Academy is a reputed online chess academy that works towards broadening and developing chess as a game and art among young individuals and students.</p>
                        <p>Once you enroll your child in our chess training academy, you will be amazed to see the positive development in your child. They will get a new direction after learning the game from our experts. </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="abt1-img">
                        <img src="https://leeds.ams3.digitaloceanspaces.com/media/qW6uzqDOh2UkzmCkMUT8zkEzLIijmRJ1NFwx9EsR.jpg" alt="Chess Academy" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="abt-box abt-sec2">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-lg-6 col-md-12">
                    <div class="abt-txt">
                        <h2>About Veerangna Chess Academy</h2>
                        <p>Veerangna Chess Academy was founded with the vision of making quality chess education accessible to learners of all ages 5 to 15 years and backgrounds. Established by Mrs. Malti Damele (Founder) and Mr. KalKa Prasad Damele (Co-Founder), the Academy is built on a proud family legacy of excellence in chess.</p>
                                                <p>Chess has been at the heart of the Damele family for generations. Their son is an International FIDE-rated player, carrying forward their passion at a professional level. Adding to this legacy, their grandson won an international trophy at just six years old, showcasing extraordinary talent and inspiring the Academy’s mission.</p>
                                                                        <p>At Veerangna Chess Academy, we believe chess is more than a game – it is a powerful tool for developing strategic thinking, discipline, confidence, and lifelong learning. Our programs are carefully designed to guide beginners, intermediate learners, and advanced players through a structured path of growth.</p>
                        <ul>
                            <li>
                                <p class="abt-seo2">Nurture Young Talent</p>
                                <p class="inst-h6">We aim to nurture young talent and prepare them for State, National and  International competitions through professional coaching and personalized attention.</p>
                            </li>
                            <li>
                                <p class="abt-seo2">Affordable, High-Quality Education</p>
                                <p class="inst-h6">Our mission is to provide affordable, high-quality chess education that empowers students from all walks of life to learn, grow, and excel.</p>
                            </li>
                            <li>
                                <p class="abt-seo2">Promote Intellectual Growth</p>
                                <p class="inst-h6">We promote chess as a medium for intellectual and personal development, helping students enhance focus, patience, and decision-making skills.
Our commitment is simple – to inspire, train, and shape the next generation of chess players who will carry forward the spirit of excellence.
</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="abt2-img">
                        <img src="https://images7.alphacoders.com/415/thumb-1920-415175.jpg" alt="About Veerangna Chess Academy" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Success Story -->
        <div class="abt-box abt-sec4">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="abt-txt">
                        <h3>Our Success Story</h3>
                        <p>Our journey is rooted in a proud heritage:</p>
                        <ul>
                            <li><p class="inst-h6">Our son, an International FIDE-rated player, has carried the family’s vision of excellence onto the global stage.</p></li>
                            <li><p class="inst-h6">Our grandson, with remarkable skill and determination, won his first international trophy at just six years old — proving that dedication knows no age.</p></li>
                        </ul>
                        <p>At Veerangna Chess Academy, every student’s growth is part of our ongoing success story. We believe that with the right guidance, discipline, and opportunities, each learner can achieve greatness and contribute to the expanding legacy of chess.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-9">
                    <div class="abt4-img">
                        <img src="{{asset('frontend/images/1692339337.png')}}" alt="Veerangna Chess Academy Success Story" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

    
    <!---->
      <section class="why-veerangna-pro position-relative">
  <div class="container container-custom">
    <div class="row align-items-center">

      <!-- Text Side -->
      <div class="col-lg-7 col-md-12 wow fadeInLeft slow go">
        <div class="why-content">
          <h3 class="why-title">
            Why Choose <span>Veerangna Chess Academy</span>
          </h3>
          <p class="why-intro">
    We combine legacy, innovation, and passion to shape thinkers, achievers, and champions through chess excellence.
          </p>

          <ul class="why-features">
            <li>
              <div class="why-icon"><i class="fas fa-crown"></i></div>
              <div>
                <h5>Legacy of Excellence</h5>
                <p>
                From a family of International FIDE-rated players, our foundation is built on passion, discipline, and global achievement.
                </p>
              </div>
            </li>

            <li>
              <div class="why-icon"><i class="fas fa-chess-board"></i></div>
              <div>
                <h5>Structured & Affordable Learning</h5>
                <p>
                 From Novice to  Professionals — our affordable programs offer strategic growth and personalized coaching.
                </p>
              </div>
            </li>

            <li>
              <div class="why-icon"><i class="fas fa-chess-king"></i></div>
              <div>
                <h5>FIDE-rated Expert Coaches</h5>
                <p>
               Our team of certified, FIDE-rated Coach guides every student to excel in State, National, and International tournaments.
                </p>
              </div>
            </li>

            <li>
              <div class="why-icon"><i class="fas fa-brain"></i></div>
              <div>
                <h5>Holistic Mind Development</h5>
                <p>
                Beyond the board — we nurture decision-making, focus, and creativity for success in life and academics.
                </p>
              </div>
            </li>

            <li>
              <div class="why-icon"><i class="fas fa-hand-holding-heart"></i></div>
              <div>
                <h5>Supportive Mentorship</h5>
                <p>
   Every learner gets individual attention, positive motivation, and a nurturing environment to grow.
                </p>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <!-- Image Side -->
      <div class="col-lg-5 col-md-12 position-relative wow fadeInRight slow go">
        <div class="why-image-wrapper">
          <div class="orb"></div>
          <div class="orb2"></div>
          <img src="{{ asset('frontend/images/1692339241.png') }}" alt="Chess Academy" class="why-main-img" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Testimonial Section -->
<section class="testimonials">
  <div class="container">
    <span class="section-label">WHAT OUR MEMBERS SAY</span>
    <h2>Voices That Make the Move Worthwhile</h2>
    <!--<p>From <strong>beginners learning</strong> their first opening to seasoned players honing tournament strategies, our members share how being part of the club.</p>-->

    <div class="testimonial-slider">
      <button class="prev">&#8592;</button>
      <div class="testimonial-wrapper">

        <!-- Testimonial 1 -->
        <div class="testimonial-card">
          <p>“My son has developed amazing focus and confidence after joining Veerangna Chess Academy. The coaches are very supportive and teach with great patience.”</p>
          <div class="testimonial-user">
            <img src="{{asset('usr.png')}}" alt="Vihan's Father">
            <div>
              <span class="name">Vihan's Father</span>
              <span class="rating">★ 5.0</span>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="testimonial-card">
          <p>“The online classes are very interactive and well-planned. I can see visible improvement in my child’s strategic thinking and discipline.”</p>
          <div class="testimonial-user">
            <img src="{{asset('usr.png')}}" alt="Vedika's Mother">
            <div>
              <span class="name">Vedika's Mother</span>
              <span class="rating">★ 4.8</span>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="testimonial-card">
          <p>“I appreciate how the academy motivates kids to think creatively and handle challenges calmly — not just in chess but in real life too.”</p>
          <div class="testimonial-user">
            <img src="{{asset('usr.png')}}" alt="Naincy's Mother">
            <div>
              <span class="name">Naincy's Mother</span>
              <span class="rating">★ 5.0</span>
            </div>
          </div>
        </div>

      </div>
      <button class="next">&#8594;</button>
    </div>
  </div>
</section>

    <!---->
    <!-- In your Blade file (e.g., welcome.blade.php) -->


<!-- Bootstrap JS (very important for carousel to work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const wrapper = document.querySelector('.testimonial-wrapper');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');
const cards = document.querySelectorAll('.testimonial-card'); // har card ka class
const scrollAmount = cards[0].offsetWidth + 20; // card width + gap
const intervalTime = 3000; // 3 sec auto slide

// Auto slide function
let autoSlide = setInterval(slideNext, intervalTime);

function slideNext() {
  if(wrapper.scrollLeft + wrapper.offsetWidth >= wrapper.scrollWidth) {
    // agar end pe pahunch gaye, wapas start
    wrapper.scrollTo({ left: 0, behavior: 'smooth' });
  } else {
    wrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
  }
}

function slidePrev() {
  if(wrapper.scrollLeft === 0) {
    // agar start pe hai, end pe scroll kare
    wrapper.scrollTo({ left: wrapper.scrollWidth, behavior: 'smooth' });
  } else {
    wrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
  }
}

// Buttons ke liye
prevBtn.addEventListener('click', () => {
  slidePrev();
  resetAutoSlide();
});

nextBtn.addEventListener('click', () => {
  slideNext();
  resetAutoSlide();
});

// Auto slide reset karne ke liye
function resetAutoSlide() {
  clearInterval(autoSlide);
  autoSlide = setInterval(slideNext, intervalTime);
}
</script>

<x-footer />



</body></html>