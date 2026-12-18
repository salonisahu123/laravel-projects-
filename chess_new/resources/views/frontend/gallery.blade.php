<!DOCTYPE html>
<html lang="en">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<body>

<x-header />

<div class="banner-pad"></div>

<!-- Banner -->
<section class="banner home_changes4 position-relative">
  <style>
    .carousel-inner img {
      height: 500px;
      object-fit: cover;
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
  </style>

  <div class="carousel-inner">
    <div class="carousel-item active position-relative">
      <img src="{{ asset('frontend/images/banners/b1.jpg') }}" class="d-block w-100" alt="chessbrainz" loading="lazy">
      <div class="banner-text">Our <span style="color:#eda233;">Gallery</span></div>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section class="gallery-page py-5">
  <style>
    .gallery-page {
      background: #fef9f5;
      font-family: 'Poppins', sans-serif;
    }

    .gallery-heading {
      text-align: center;
      margin-bottom: 50px;
    }

    .gallery-heading h2 {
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

    .gallery-heading h2::after {
      content: '';
      position: absolute;
      left: 50%;
      bottom: -10px;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: #eda233;
      border-radius: 2px;
    }

    .gallery-inr {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
    }

    .gallery-inr a {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .gallery-inr img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
      border-radius: 12px;
    }

    .gallery-inr a:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
    }

    .gallery-inr a:hover img {
      transform: scale(1.08);
    }

    .gallery-inr a::after {
      content: "View Photo";
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      font-size: 16px;
      font-weight: 500;
      text-align: center;
      padding: 10px 0;
      opacity: 0;
      transform: translateY(100%);
      transition: all 0.4s ease;
    }

    .gallery-inr a:hover::after {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 576px) {
      .gallery-heading h2 {
        font-size: 1.8rem;
      }
    }
  </style>

  <div class="container">
    <div class="gallery-heading">
      <h2>Memorable Moments</h2>
    </div>

    <div class="gallery-inr">
      <a href="{{ asset('frontend/images/1.jpeg') }}" data-lightbox="gallery">
        <img src="{{ asset('frontend/images/1.jpeg') }}" alt="Student One">
      </a>
      <a href="{{ asset('frontend/images/2.jpeg') }}" data-lightbox="gallery">
        <img src="{{ asset('frontend/images/2.jpeg') }}" alt="Student Two">
      </a>
      <a href="{{ asset('frontend/images/3.jpeg') }}" data-lightbox="gallery">
        <img src="{{ asset('frontend/images/3.jpeg') }}" alt="Student Three">
      </a>
      <a href="{{ asset('frontend/images/4.jpeg') }}" data-lightbox="gallery" >
        <img src="{{ asset('frontend/images/4.jpeg') }}" alt="Student Four">
      </a>
      <!--<a href="{{ asset('frontend/images/5.jpeg') }}" data-lightbox="gallery" >-->
      <!--  <img src="{{ asset('frontend/images/5.jpeg') }}" alt="Student Five">-->
      <!--</a>-->
      <!--<a href="{{ asset('frontend/images/6.jpeg') }}" data-lightbox="gallery" >-->
      <!--  <img src="{{ asset('frontend/images/6.jpeg') }}" alt="Student Six">-->
      </a>
    </div>
  </div>
</section>


<x-footer />


<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
