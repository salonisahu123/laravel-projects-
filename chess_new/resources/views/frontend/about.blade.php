<!DOCTYPE html>
<html lang="en">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
/* Default Desktop Height */
.carousel-inner img {
    height: 500px;
    object-fit: cover;
    width: 100%;
}

/* Mobile View (max-width: 576px) */
@media (max-width: 576px) {
    .carousel-inner img {
        height: 300px !important; /* Mobile ke liye height */
        object-fit: cover;
    }
}


    .banner-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        text-align: center;
        font-size: 48px;
        font-weight: 700;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);
    }

    @media (max-width: 768px) {
        .banner-text {
            font-size: 32px;
        }
    }
    
    
    /**/

.about-section {
  padding: 0px 20px !important;
  background-color: #f9f9f9;
  font-family: 'Poppins', sans-serif;
}

.about-wrapper {
  display: flex;
  align-items: center;
  gap: 50px;
  flex-wrap: wrap;
}

.about-img {

  text-align: center;
}

.about-img img {
  width: 100%;
  max-width: 650px; /* Bigger image */
  border-radius: 15px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.about-content {
  flex: 1 1 450px;
}

.about-content .section-title {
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

/* Add an underline accent to the title */
.about-content .section-title::after {
  content: '';
  display: block;
  width: 60px;
  height: 4px;
  background-color: #ffb400;
  margin-top: 8px;
  border-radius: 2px;
}

.about-content p {
    font-family: 'PT Sans', sans-serif !important;
    font-size: 16px;
    color: #374151;
    line-height: 1.8;
    margin-bottom: 15px;
    text-align: justify;  /* Paragraph justified */
}

.about-content ul {
  list-style: none;
  margin-bottom: 20px;
  padding-left: 0;
}

.about-content ul li {
  position: relative;
  padding-left: 25px;
  margin-bottom: 10px;
  font-size: 15px;
  color: #444;
}

.about-content ul li::before {
  content: '✔'; /* modern check icon */
  position: absolute;
  left: 0;
  color: #ffb400;
  font-size: 16px;
  top: 0;
}


.btn-learn {
  display: inline-block;
  padding: 14px 36px;
  background-color: #ffb400;
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}

.btn-learn:hover {
  background-color: #e69500;
  transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 991px) {
  .about-wrapper {
    flex-direction: column;
  }
  
  .about-img, .about-content {
    text-align: center;
  }
  
  .about-content ul {
    padding-left: 20px;
  }
}

    
    /**/
.awards-section {
  background: #fff9c4; /* light yellow */
  padding: 20px 60px;
  text-align: center;
  font-family: 'Poppins', sans-serif;
  margin-top:40px;
}

.section-title {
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


.section-desc {
    font-family: 'PT Sans', sans-serif !important;
    font-size: 16px;
    color: #374151;
    line-height: 1.8;
    margin-bottom: 15px;
    text-align: justify;  /* Paragraph justified */
}

.awards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
padding-top:40px;
  justify-items: center;
}

.award-item {
  width: 250px;
  background: #fff;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}

.award-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 35px rgba(0,0,0,0.2);
}

.award-item img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 15px;
  margin-bottom: 15px;
}

.award-item p {
  font-weight: 600;
  color: #333;
  font-size: 1rem;
}

/**/

.team-section {
    font-family: 'Poppins', sans-serif;
    margin-top:40px;
}

.team-title {
    font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
    line-height: 1.05 !important;
    font-size: 40px !important;
    letter-spacing: -0.5px !important;
    color: #3b2a18 !important;
    text-transform: none !important;
    margin-bottom: 20px !important;
    -webkit-font-smoothing: antialiased !important;
}
.team-member {
    background: #fff;
    padding: 0px;
    height:222px;
    border-radius: 15px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.team-img {
    width: 120px;
    height: 120px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 50%;
}
.team-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.team-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #222;
}
.team-role {
    font-size: 0.95rem;
    color: #777;
}
@media (max-width: 991px) {
    .team-img {
        width: 100px;
        height: 100px;
    }
}
@media (max-width: 575px) {
    .team-member {
        padding: 15px;
    }
    .team-name {
        font-size: 1rem;
    }
}
    </style>
<body>

<x-header />

    <!-- End Facebook Pixel Code -->

    <div class="banner-pad"></div>
    <!-- Header page -->

         <section class="banner home_changes4 position-relative">



            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active position-relative">
                    <img src="{{ asset('frontend/images/banners/b1.jpg') }}" class="d-block w-100" alt="chessbrainz" loading="lazy">
                    <div class="banner-text"> Our <span style="color:#eda233;">About Us</span></div>
                </div>
            </div>

        </section>
        <!--<div class="container">-->
            
        <!--    <div class="row">-->
        <!--        <div class="col-lg-8 order-lg-1 order-md-2 order-sm-2 order-2 team_pn wow fadeInLeft slow go">-->
        <!--            <p>-->
        <!--                Veerangna Chess Academy was founded with the vision of making quality chess education accessible-->
        <!--                to learners of all ages and backgrounds.-->
        <!--                Established by Mrs. Malti Damele (Founder) and Mr. Kal Ka Prasad Damele (Co-Founder), the-->
        <!--                Academy is built on a proud family legacy of excellence in chess.-->
        <!--            </p>-->
        <!--            <p>-->
        <!--                Chess has been at the heart of the Damele family for generations. Their son is an International-->
        <!--                FIDE-rated player, carrying forward their passion at a professional level.-->
        <!--                Adding to this legacy, their grandson won an international trophy at just six years old,-->
        <!--                showcasing extraordinary talent and inspiring the Academy’s mission.-->
        <!--            </p>-->
        <!--            <p>-->
        <!--                At Veerangna Chess Academy, we believe chess is more than a game – it is a powerful tool for-->
        <!--                developing strategic thinking, discipline, confidence, and lifelong learning.-->
        <!--                Our programs are carefully designed to guide beginners, intermediate learners, and advanced-->
        <!--                players through a structured path of growth.-->
        <!--            </p>-->
        <!--            <p>-->
        <!--                With professional coaching, personalized attention, and a supportive environment, we aim to:-->
        <!--            <ul>-->
        <!--                <li>Nurture young talent and prepare them for national and international competitions.</li>-->
        <!--                <li>Provide affordable, high-quality chess education for all.</li>-->
        <!--                <li>Promote chess as a medium for intellectual and personal development.</li>-->
        <!--            </ul>-->
        <!--            </p>-->

        <!--        </div>-->

        <!--        <div class="col-lg-4 order-lg-1 order-md-1 order-sm-1 order-1">-->
        <!--            <div class="team-top-img">-->
        <!--                <img src="{{ asset('frontend/images/fo&co.jpeg') }}" alt="">-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

<section class="about-section">
  <div class="container">
    <div class="about-wrapper">
      <!-- Image -->
      <div class="about-img">
        <img src="{{ asset('frontend/images/fo&co.jpeg') }}" alt="Chess Piece">
      </div>
      
      <!-- Content -->
      <div class="about-content">
        <h2 class="section-title">About Us</h2>
        <p>
          Veerangna Chess Academy was founded with the vision of making quality chess education accessible
          to learners of all ages and backgrounds. Established by <strong>Mrs. Malti Damele (Founder)</strong> and
          <strong>Mr. KalKa Prasad Damele (Co-Founder)</strong>, the Academy is built on a proud family legacy of excellence in chess.
        </p>
        <p>
        Chess has been at the heart of the Damele family for generations. Their son is an International FIDE-rated player, carrying forward their passion at a professional level. Adding to this legacy, their grandson won an international trophy at just six years old — showcasing extraordinary talent and inspiring the Academy’s mission.
        </p>
        <p>
At Veerangna Chess Academy, we believe chess is more than a game – it is a powerful tool for developing strategic thinking, discipline, confidence, and lifelong learning. Our programs are carefully designed to guide beginners, intermediate learners, and advanced players through a structured path of growth.
        </p>
        <p>With professional coaching, personalized attention, and a supportive environment, we aim to:</p>
        <ul>
          <li>Nurture young talent and prepare them for national and international competitions.</li>
          <li>	Provide affordable, high-quality chess education for all.</li>
          <li>Promote chess as a medium for intellectual and personal development.</li>
        </ul>

      </div>
    </div>
  </div>
</section>


  
  



  <!---->
    <!--  <div class="com-chess gal-pg-com ">-->
    <!--    <div class="chess-lt fadeInLeft slow go wow for_cc_rrmm">-->
    <!--        <img src="{{ asset('frontend/images/chess-board.webp') }}" alt="">-->
    <!--    </div>-->
    <!--    <div class="chess-rt fadeInRight slow go wow">-->
    <!--        <h2>Become A chess master with us!</h2>-->
    <!--      <p>-->
    <!--            Enroll today in Veerangna Chess Academy to start your Chess journey.-->
    <!--            You will be amazed with the joy of learning and mastering the game of-->
    <!--            Chess.-->
    <!--        </p>-->
    <!--        <a href="{{url('contact-us')}}"> Contact Now</a>-->
    <!--    </div>-->
    <!--</div>-->
  <!-- Team Section -->
<!-- Team Section -->
<section class="team-section py-5" style="background-color: #f9f9f9;">
    <div class="container text-center">
       <p style="font-size:16px;">We love what we do</p>
        <h3 class="team-title mb-5">Meet Our Team</h3>

        <div class="row justify-content-center g-4">
            <!-- Team Member -->
                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="team-member shadow-sm rounded">
                    <div class="team-img">
                        <img src="{{asset('neelam.jpeg')}}" alt="Neelam">
                    </div>
                    <h5 class="team-name mt-3">Neelam</h5>
                    <p class="team-role">Head of Operations</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="team-member shadow-sm rounded">
                    <div class="team-img">
                        <img src="{{asset('hemant (1).jpeg')}}" alt="Hemant">
                    </div>
                    <h5 class="team-name mt-3">Hemant </h5>
                    <p class="team-role">Head of sales and Marketing</p>
                     <div class="team-social mt-2">
                       <p class="team-role"></p> 
                        <!-- Social icons optional -->
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="team-member shadow-sm rounded">
                    <div class="team-img">
                        <img src="{{asset('Subhrajit.jpeg')}}" alt="Hemant">
                    </div>
                    <h5 class="team-name mt-3">Subhrajit Dey </h5>
                    <p class="team-role">Head Coach</p>
                    <div class="team-social mt-2">
                       <p class="team-role">FIDE Rating - 2156</p> 
                        <!-- Social icons optional -->
                    </div>
                </div>
            </div>
       
        </div>
    </div>
</section>


    </div>


<x-footer />


<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


