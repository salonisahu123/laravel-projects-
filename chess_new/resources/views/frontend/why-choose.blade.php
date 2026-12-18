<!DOCTYPE html>
<html lang="en">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<body>

<x-header />

<!-- BANNER SECTION -->
<section class="banner home_changes4 position-relative">

  <style>
/* --- BANNER STYLING --- */
.banner {
  margin-top: 0 !important;
  padding: 0 !important;
  position: relative;
  overflow: hidden;
}

.carousel-inner img {
  height: 550px;
      margin-top: 110px;
  object-fit: cover;
  width: 100%;
  display: block;
}

@media (max-width: 576px) {
    .carousel-inner img {
        height: 300px !important; /* Mobile ke liye height */
        object-fit: cover;
        margin-top:30px;
    }
}
.banner-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: #fff;
  text-align: center;
  font-size: 52px;
  font-weight: 700;
  text-shadow: 0 3px 15px rgba(0, 0, 0, 0.6);
  letter-spacing: 1px;
  font-family: 'Poppins', sans-serif;
}

.banner-text span {
  color: #eda233;
}

@media (max-width: 992px) {
  .banner-text {
    font-size: 42px;
  }
  .carousel-inner img {
    height: 420px;
  }
}

@media (max-width: 768px) {
  .banner-text {
    font-size: 32px;
    padding: 0 15px;
  }
  .carousel-inner img {
    height: 350px;
  }
}

@media (max-width: 480px) {
  .banner-text {
    font-size: 26px;
  }
  .carousel-inner img {
    height: 300px;
  }
}

/* --- WHY CHOOSE US SECTION --- */
.gallery-page {
  background: #fef9f5;
  font-family: 'Poppins', sans-serif;
  padding: 40px 0;
}

.extra-cont-sec h2 {
  font-family: "League Spartan", "Roboto", sans-serif !important;
  font-weight: 700 !important;
  margin: 0 auto 8px !important;
  line-height: 1.1 !important;
  font-size: 40px !important;
  letter-spacing: -0.5px !important;
  color: #3b2a18 !important;
  text-transform: none !important;
  -webkit-font-smoothing: antialiased !important;
  text-align: center;
  position: relative;
}

.extra-cont-sec h2::after {
  content: "";
  display: block;
  width: 80px;
  height: 4px;
  background: #eda233;
  margin: 10px auto 0;
  border-radius: 2px;
}

.extra-cont-sec p {
  font-size: 16px;
  line-height: 1.8;
  color: #555;
  max-width: 900px;
  margin: 0 auto 40px;
  text-align: center;
  font-family: "PT Sans", "Roboto", sans-serif !important;
  font-weight: 400 !important;
}

/* GRID LAYOUT */
.extra-cont-sec ul {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 25px;
  list-style: none;
  max-width: 1100px;
  margin: 0 auto;
  padding: 0;
}

.extra-cont-sec ul li {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  padding: 25px;
  color: #444;
  font-size: 15px;
  line-height: 1.7;
  transition: all 0.3s ease;
  text-align: justify;
}

.extra-cont-sec ul li:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.extra-cont-sec ul li strong {
  display: block;
  font-size: 17px;
  margin-bottom: 8px;
  color: #222;
}

/* Responsive Grid */
@media (max-width: 992px) {
  .extra-cont-sec ul {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .extra-cont-sec ul {
    grid-template-columns: 1fr;
  }
  .extra-cont-sec h2 {
    font-size: 28px !important;
  }
  .extra-cont-sec p {
    font-size: 14px;
    margin-bottom: 30px;
  }
}

/* --- CHESS CTA SECTION --- */
.com-chess {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  padding: 60px 20px;
  background: #fff;
  gap: 40px;
}

.chess-lt img {
  width: 100%;
  max-width: 480px;
  border-radius: 15px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
}

.chess-rt {
  flex: 1;
  max-width: 500px;
  margin-left: 40px;
}

.chess-rt h2 {
  font-size: 34px;
  color: #222;
  font-weight: 700;
  margin-bottom: 15px;
  text-align: center;
}

.chess-rt p {
  color: #555;
  font-size: 16px;
  line-height: 1.8;
  margin-bottom: 25px;
  text-align: center;
}

.chess-rt a {
  background: #eda233;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  padding: 12px 30px;
  border-radius: 30px;
  box-shadow: 0 4px 15px rgba(237,162,51,0.4);
  transition: all 0.3s ease;
  display: inline-block;
}

.chess-rt a:hover {
  background: #c9871d;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

/* Responsive CTA */
@media (max-width: 991px) {
  .com-chess {
    flex-direction: column;
    text-align: center;
  }
  .chess-rt {
    margin-left: 0;
    margin-top: 30px;
  }
  .chess-rt h2 {
    font-size: 28px;
  }
  .chess-rt p {
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  .chess-rt h2 {
    font-size: 24px;
  }
  .chess-rt p {
    font-size: 13px;
  }
}

  </style>

  <div class="carousel-inner">
    <div class="carousel-item active position-relative">
      <img src="{{ asset('frontend/images/banners/b1.jpg') }}" class="d-block w-100" alt="Veerangna Chess Academy" loading="lazy">
      <div class="banner-text">Why <span>Choose Us</span></div>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US CONTENT -->
<section class="gallery-page">
  <div class="container">
    <div class="extra-cont-sec text-center">
      <h2 >Why Choose Us</h2>
      <p>At <strong>Veerangna Chess Academy</strong>, we combine tradition, expertise, and innovation to provide an enriching chess learning experience. Here’s why students and parents trust us:</p>
      
      <ul>
        <li><strong>Legacy of Excellence:</strong> Backed by a family of accomplished chess players – including an International FIDE-rated player and a grandchild who achieved international success at the age of six – we bring unmatched passion and credibility to the game.</li>
        <li><strong>Structured & Affordable Learning:</strong>Our programs are designed to cater to all levels, from novice to advanced players, ensuring professional coaching at an affordable cost.</li>
        <li><strong>Experienced FIDE-rated Coaches:</strong> All our coaches are FIDE-rated and highly experienced. They specialize in nurturing young talents and preparing them to compete confidently at District, State, National, and International level chess tournaments.</li>
        <li><strong>Holistic Growth:</strong> We believe chess is more than a game – it develops critical thinking, decision-making, and confidence that benefit students in academics and life.</li>
        <li><strong>Supportive Environment:</strong> Every learner is nurtured with personal attention, encouragement, and the right balance of challenge and motivation.</li>
      </ul>

      <p>At <strong>Veerangna Chess Academy</strong>, we don’t just create chess players – we build thinkers, achievers, and champions for life.</p>
    </div>
  </div>
</section>


<x-footer />


<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
