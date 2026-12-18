<!DOCTYPE html>
<html lang="en">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<body>

<x-header />
    <!-- End Facebook Pixel Code -->

    <div class="banner-pad"></div>
     <section class="banner home_changes4 position-relative">

    <style>
    .carousel-inner img {
        height: 500px; /* Set desired height */
        object-fit: cover; /* Makes image cover the container without stretching */
        width: 100%;
    }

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
    

.courses-new {
  width: 100%;
  background: #fff;
  font-family: 'Poppins', sans-serif;
 }

.courses-new .container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 20px; /* side padding for smaller screens */
}

.hdr-dline {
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
    text-align:center;
}

.hdr-dline .ln1, .hdr-dline .ln2 {
  display: block;
  height: 3px;
  width: 50px;
  background: #eda233;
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
      font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
}

.crs-list {
  list-style: none;
  padding: 0;
  margin: 0 0 20px 0;
  text-align: left;
  flex-grow: 1;
}

.crs-list li {
  padding: 6px 0;
  border-bottom: 1px dashed #eda233;
  font-size: 0.95rem;
  color: #555;
}

.crs-btn {
  display: inline-block;
  padding: 10px 20px;
  background: #eda233;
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
  font-family: 'Poppins', sans-serif;
}

.chess-services-contrast h2 {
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
    text-align:center;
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
      font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
}

.service-card p {
  color: #f8f1e8;
  font-size: 0.95rem;
  line-height: 1.6;
      font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
}


/**/
.chess-grandmasters {
  position: relative;
  background: url('{{ asset('frontend/images/banners/chess-coach-bg.jpg') }}') center/cover no-repeat;
  padding: 100px 20px;
  text-align: center;
  font-family: 'Poppins', sans-serif;
  color: #fff;
  overflow: hidden;
}

.chess-grandmasters .overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(20, 10, 0, 0.6); /* subtle dark layer */
  z-index: 1;
}

.chess-grandmasters .container {
  position: relative;
  z-index: 2;
  max-width: 1200px;
  margin: 0 auto;
}

.chess-grandmasters h2 {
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
    text-align:center;
}

.chess-grandmasters .subtext {
    font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
  color: #fceec9;
  margin-bottom: 60px;
}

.gm-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.gm-card {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 15px;
  overflow: hidden;
  padding: 25px 20px;
  backdrop-filter: blur(6px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: all 0.4s ease;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
}

.gm-card:hover {
  transform: translateY(-8px);
  border-color: #f5c16c;
  box-shadow: 0 15px 35px rgba(245, 193, 108, 0.3);
}

.gm-img {
  overflow: hidden;
  border-radius: 12px;
  margin-bottom: 20px;
}

.gm-img img {
  width: 100%;
  height: 300px;
  object-fit: cover;
  transition: all 0.5s ease;
  border-radius: 12px;
}

.gm-card:hover img {
  transform: scale(1.1);
}

.gm-card h4 {
  font-size: 1.3rem;
  font-weight: 600;
  color: #ffdf9e;
  margin-bottom: 10px;
      font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
}

.gm-card p {
  font-size: 0.95rem;
  color: #f8f1e8;
  line-height: 1.6;
      font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
}

/**/

/* 🌟 Chess CTA Section */
.chess-cta {
  width: 100%;
  background: linear-gradient(135deg, #fff8f0, #f5f0e6);
  padding: 60px 20px;
  font-family: 'Poppins', sans-serif;
  position: relative;
  overflow: hidden;
}

.chess-cta::before {
  content: "";
  position: absolute;
  top: -50px;
  right: -50px;
  width: 180px;
  height: 180px;
  background: rgba(194, 146, 59, 0.1);
  border-radius: 50%;
  z-index: 0;
}

.cta-container {
  max-width: 1200px;
  margin: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 40px;
  flex-wrap: wrap;
  position: relative;
  z-index: 2;
}

/* ===== Text Section ===== */
.cta-text {
  flex: 1 1 500px;
  text-align: left;
}

.cta-text h2 {
  font-size: 3rem;
  font-weight: 700;
  color: #3b2a18;
  margin-bottom: 20px;
  line-height: 1.2;
}

.cta-text p {
  font-size: 1.2rem;
  color: #5c4631;
  line-height: 1.8;
  margin-bottom: 30px;
  font-family: "PT Sans", "Roboto", sans-serif !important;
  font-weight: 400 !important;
}

/* ===== Button Styling ===== */
.cta-btn {
  display: inline-block;
  padding: 15px 40px;
  background: linear-gradient(90deg, #c2923b, #e0b867);
  color: #fff;
  font-weight: 600;
  border-radius: 50px;
  text-decoration: none;
  font-size: 1.1rem;
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.4s ease;
}

.cta-btn:hover {
  background: linear-gradient(90deg, #ffdf9e, #c2923b);
  color: #3b2a18;
  transform: scale(1.08);
}

/* ===== Image Section ===== */
.cta-image {
  /*flex: 1 1 400px;*/
  text-align: center;
}

.cta-image img {
  max-width: 480px;
  width: 100%;
  height: auto;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  transition: transform 0.5s ease, box-shadow 0.3s ease;
}

.cta-image img:hover {
  transform: scale(1.05);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

/* 🌈 ===== Responsive: Mobile View ===== */
@media (max-width: 768px) {
  .cta-container {
    flex-direction: column-reverse;
    text-align: center;
    gap: 30px;
  }

  .cta-text {
    text-align: center;
    flex: 1 1 100%;
  }

  .cta-text h2 {
    font-size: 2rem;
    margin-bottom: 15px;
  }

  .cta-text p {
    font-size: 1rem;
    color: #4a3825;
    margin-bottom: 25px;
    line-height: 1.7;
    padding: 0 10px;
  }

  .cta-btn {
    padding: 12px 35px;
    font-size: 1rem;
    border-radius: 40px;
  }

  .cta-image img {
    width: 100%;
    max-width: 95%;
    height: auto;
    border-radius: 15px;
  }

  .chess-cta {
    padding: 50px 15px;
  }

  .chess-cta::before {
    width: 130px;
    height: 130px;
    top: -30px;
    right: -30px;
  }
}

/* 🌟 Ultra Small Screen Fix (below 480px) */
@media (max-width: 480px) {
  .cta-text h2 {
    font-size: 1.8rem;
  }

  .cta-text p {
    font-size: 0.95rem;
  }

  .cta-btn {
    padding: 10px 28px;
    font-size: 0.95rem;
  }
}
.crs-btn.disabled {
  background: #ccc;
  cursor: not-allowed;
}
    </style>

    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active position-relative">
            <img src="{{ asset('frontend/images/banners/b1.jpg') }}" class="d-block w-100" alt="chessbrainz" loading="lazy">
            <div class="banner-text">Our <span style="color:#eda233;">Services</span></div>
        </div>
    </div>

</section>
    <!-- Header page -->

            <div class="container">                
          
  
<section class="courses-section">
  <div class="container">
       <h2 class="hdr-dline">Group Classes
      <span class="ln1"></span>
      <span class="ln2"></span>
    </h2>

  <div class="row mt-4">

  <!-- Novice Level -->
  @php
    $noviceOriginal = 2000;
    $noviceDiscount = 1650;
    $novicePercent = round((($noviceOriginal - $noviceDiscount) / $noviceOriginal) * 100);
  @endphp
  <div class="col-md-3 mb-4">
    <div class="crs-card">
      <h3 class="crs-title">Novice Level</h3>
      <ul class="crs-list">
        <li>3 Month Course</li>
        <li>24 Live Sessions</li>
        <li>24x7 Student Profile Access</li>
        <li>On-Demand Recorded Classes</li>
        <li>Assignments</li>
        <li>Weekly 2 Sessions</li>
        <li>8 Sessions Per Month</li>
        <!--<li>-->
        <!--  Fee:-->
        <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $noviceOriginal }}</span>-->
        <!--  <strong style="color:#28a745;">Rs. {{ $noviceDiscount }}</strong>-->
        <!--  <span style="color:#ff5722; font-weight:bold;">({{ $novicePercent }}% OFF)</span>-->
        <!--</li>-->
      </ul>
      <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
    </div>
  </div>

  <!-- Beginner Level -->
  @php
    $beginnerOriginal = 2000;
    $beginnerDiscount = 1650;
    $beginnerPercent = round((($beginnerOriginal - $beginnerDiscount) / $beginnerOriginal) * 100);
  @endphp
  <div class="col-md-3 mb-4">
    <div class="crs-card">
      <h3 class="crs-title">Beginner Level</h3>
      <ul class="crs-list">
        <li>4 Month Course</li>
        <li>32 Live Sessions</li>
        <li>24x7 Student Profile Access</li>
        <li>On-Demand Recorded Classes</li>
        <li>16 Tournaments (Every Sunday)</li>
        <li>Assignments</li>
        <li>Weekly 2 Sessions</li>
        <li>8 Sessions Per Month</li>
        <!--<li>-->
        <!--  Fee:-->
        <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $beginnerOriginal }}</span>-->
        <!--  <strong style="color:#28a745;">Rs. {{ $beginnerDiscount }}</strong>-->
        <!--  <span style="color:#ff5722; font-weight:bold;">({{ $beginnerPercent }}% OFF)</span>-->
        <!--</li>-->
      </ul>
      <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
    </div>
  </div>

  <!-- Intermediate Level -->
  @php
    $intermediateOriginal = 2500;
    $intermediateDiscount = 2100;
    $intermediatePercent = round((($intermediateOriginal - $intermediateDiscount) / $intermediateOriginal) * 100);
  @endphp
  <div class="col-md-3 mb-4">
    <div class="crs-card">
      <h3 class="crs-title">Intermediate Level</h3>
      <ul class="crs-list">
        <li>5 Month Course</li>
        <li>40 Live Sessions</li>
        <li>24x7 Student Profile Access</li>
        <li>On-Demand Recorded Classes</li>
        <li>20 Tournaments (Every Sunday)</li>
        <li>Assignments</li>
        <li>Weekly 2 Sessions</li>
        <li>8 Sessions Per Month</li>
        <!--<li>-->
        <!--  Fee:-->
        <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $intermediateOriginal }}</span>-->
        <!--  <strong style="color:#28a745;">Rs. {{ $intermediateDiscount }}</strong>-->
        <!--  <span style="color:#ff5722; font-weight:bold;">({{ $intermediatePercent }}% OFF)</span>-->
        <!--</li>-->
      </ul>
      <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
    </div>
  </div>

  <!-- Advanced Level -->
  <div class="col-md-3 mb-4">
    <div class="crs-card">
      <h3 class="crs-title">Advanced Level</h3>
      <ul class="crs-list">
        <li>Coming Soon</li>
      </ul>
      <a href="{{url('students-front-enquiry')}}" class="crs-btn disabled" >Enroll Soon</a>
    </div>
  </div>

</div>

  </div>
</section>





            </div>            
            
            <!---->
            <!---->
               <div class="container">                
          
  
<section class="courses-section">
  <div class="container">
    <h2 class="hdr-dline">Individual Classes
      <span class="ln1"></span>
      <span class="ln2"></span>
    </h2>

    <div class="row mt-4">
      
      <!-- Novice Level -->
      @php
        $noviceOriginal = 6000;
        $noviceDiscount = 5500;
        $novicePercent = round((($noviceOriginal - $noviceDiscount) / $noviceOriginal) * 100);
      @endphp
      <div class="col-md-3 mb-4">
        <div class="crs-card">
          <h3 class="crs-title">Novice Level</h3>
          <ul class="crs-list">
            <li>3 Month Course</li>
            <li>24 Live Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>-->
            <!--  Fee:-->
            <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $noviceOriginal }}</span>-->
            <!--  <strong style="color:#28a745;">Rs. {{ $noviceDiscount }}</strong>/Month-->
              
            <!--</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Beginner Level -->
      @php
        $beginnerOriginal = 6000;
        $beginnerDiscount = 5500;
        $beginnerPercent = round((($beginnerOriginal - $beginnerDiscount) / $beginnerOriginal) * 100);
      @endphp
      <div class="col-md-3 mb-4">
        <div class="crs-card">
          <h3 class="crs-title">Beginner Level</h3>
          <ul class="crs-list">
            <li>4 Month Course</li>
            <li>32 Live Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>16 Tournaments (Every Sunday)</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>-->
            <!--  Fee:-->
            <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $beginnerOriginal }}</span>-->
            <!--  <strong style="color:#28a745;">Rs. {{ $beginnerDiscount }}</strong>/Month-->
      
            <!--</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Intermediate Level -->
      @php
        $intermediateOriginal = 7000;
        $intermediateDiscount = 6500;
        $intermediatePercent = round((($intermediateOriginal - $intermediateDiscount) / $intermediateOriginal) * 100);
      @endphp
      <div class="col-md-3 mb-4">
        <div class="crs-card">
          <h3 class="crs-title">Intermediate Level</h3>
          <ul class="crs-list">
            <li>5 Month Course</li>
            <li>40 Live Sessions</li>
            <li>24x7 Student Profile Access</li>
            <li>On-Demand Recorded Classes</li>
            <li>20 Tournaments (Every Sunday)</li>
            <li>Assignments</li>
            <li>Weekly 2 Sessions</li>
            <li>8 Sessions Per Month</li>
            <!--<li>-->
            <!--  Fee:-->
            <!--  <span style="text-decoration: line-through; color:#999;">Rs. {{ $intermediateOriginal }}</span>-->
            <!--  <strong style="color:#28a745;">Rs. {{ $intermediateDiscount }}</strong>/Month-->
              
            <!--</li>-->
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn">Enroll Now</a>
        </div>
      </div>

      <!-- Advanced Level -->
      <div class="col-md-3 mb-4">
        <div class="crs-card">
          <h3 class="crs-title">Advanced Level</h3>
          <ul class="crs-list">
            <li>Coming Soon</li>
          </ul>
          <a href="{{url('students-front-enquiry')}}" class="crs-btn disabled" disabled>Enroll Soon</a>
        </div>
      </div>
    </div>
  </div>
</section>






            </div>     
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
        <p>Participate in academy-level  tournaments to improve your competitive experience.</p>
      </div>

      <div class="service-card">
        <i class="fa-solid fa-chess-pawn"></i>
        <h4>Beginner Programs</h4>
        <p>Structured beginner-friendly programs for kids to learn the fundamentals of chess.</p>
      </div>
    </div>
  </div>
</section>

<!---->

<!---->

<!---->
<!-- MEET OUR GRANDMASTERS SECTION -->
<!--<section class="chess-grandmasters">-->
<!--  <div class="overlay"></div>-->
<!--  <div class="container">-->
<!--    <h2>Meet Our Grandmasters</h2>-->
<!--    <p class="subtext">Learn from world-class chess mentors who have trained champions worldwide</p>-->

<!--    <div class="gm-grid">-->
<!--      <div class="gm-card">-->
<!--        <div class="gm-img">-->
<!--          <img src="{{ asset('frontend/images/trainers/gm1.jpg') }}" alt="Grandmaster 1" loading="lazy">-->
<!--        </div>-->
<!--        <h4>GM Arjun Rao</h4>-->
<!--        <p>International Grandmaster with 15+ years of coaching experience. Specialized in opening strategies.</p>-->
<!--      </div>-->

<!--      <div class="gm-card">-->
<!--        <div class="gm-img">-->
<!--          <img src="{{ asset('frontend/images/trainers/gm2.jpg') }}" alt="Grandmaster 2" loading="lazy">-->
<!--        </div>-->
<!--        <h4>IM Sneha Kapoor</h4>-->
<!--        <p>Indiaâ€™s top-rated female International Master. Focused on endgame mastery and visualization training.</p>-->
<!--      </div>-->

<!--      <div class="gm-card">-->
<!--        <div class="gm-img">-->
<!--          <img src="{{ asset('frontend/images/trainers/gm3.jpg') }}" alt="Grandmaster 3" loading="lazy">-->
<!--        </div>-->
<!--        <h4>FM Rohan Mehta</h4>-->
<!--        <p>FIDE Master with expertise in tactical play and beginner transformation programs for young players.</p>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->


<!---->

<section class="chess-cta">
  <div class="cta-container">
    <div class="cta-text">
      <h2>Start Your Chess Journey Today</h2>
      <p>Join our academy and learn from world-class coaches. Master tactics, strategy, and compete at the highest level.</p>
      <a href="{{url('students-front-enquiry')}}" class="cta-btn">Enroll Now</a>
    </div>
    <div class="cta-image">
      <img src="https://t3.ftcdn.net/jpg/16/06/34/88/360_F_1606348896_jOrQEEfFGklk66WA9knpP8gthwsChE4n.jpg" alt="Chess Illustration" loading="lazy">
    </div>
  </div>
</section>
<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

       


<x-footer />


<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
