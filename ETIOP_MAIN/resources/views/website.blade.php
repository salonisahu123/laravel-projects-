<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <title>ETIOP - Every Thing in One Place</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<meta name="google-site-verification" content="vDfiqZeSYiUN4BYowHHX-9a8AQyTSRmqWmiIjSkQQZ0" />

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-eduwell-style.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">

<style>
    /* General Styles */
    .align-self-center {
        align-self: center !important;
        margin-bottom: auto;
    }

    /* Reduce space between Testimonials and Contact Us */
    .testimonials {
        margin-bottom: 20px;
        padding-bottom: 20px;
    }
    .contact-us {
        margin-top: 10px;
        padding-top: 10px;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        /* Services Section */
        .services .section-heading {
            text-align: center;
        }
        .owl-service-item .item {
            text-align: center;
            padding: 10px;
        }
        .service-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .service-item .icon img {
            width: 120px; /* Adjusted for better mobile view */
            height: auto;
            max-height: 70px;
        }
        .service-item h4 {
            font-size: 16px;
            margin-top: 8px;
        }
        .owl-carousel .owl-item {
            display: flex;
            justify-content: center;
        }

        /* Contact Section */
        .contact-us .row {
            flex-direction: column;
            align-items: center;
        }
        .contact-us .col-lg-8, 
        .contact-us .col-lg-4 {
            width: 100%;
            padding: 10px;
        }
        .contact-info {
            text-align: center;
            margin-bottom: 15px;
        }
        .contact-info .icon {
            display: block;
            margin: auto;
        }
        iframe {
            height: 300px !important;
        }

        /* Call to Action (CTA) Section */
        .simple-cta .row {
            flex-direction: column-reverse;
            text-align: center;
        }
        .left-image img {
            width: 100%;
            max-width: 300px;
            margin: auto;
        }

        /* Testimonials Section */
        .owl-testimonials .item {
            text-align: center;
            padding: 15px;
        }
        .owl-testimonials .item p {
            font-size: 14px;
        }
        .owl-testimonials .item img {
            width: 40px;
        }

        /* Reduce space between Testimonials and Contact Us on mobile */
        .testimonials {
            margin-bottom: 10px;
            padding-bottom: 10px;
        }
        .contact-us {
            margin-top: 5px;
            padding-top: 5px;
        }
    }
</style>


  </head>

<body>


  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <nav class="main-nav">
                      <!-- ***** Logo Start ***** -->
                     <a href="index.html" class="logo">
    <h1 style="margin-top: 10px;">ETIOP</h1>
    <p style="font-size: 14px; color: #fcfcfa;">Everything In One Place</p>
</a>

                      <!-- ***** Logo End ***** -->
                      <!-- ***** Menu Start ***** -->
                      <ul class="nav">
                          <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
                          <li class="scroll-to-section"><a href="#services">Services</a></li>
                          <li class="scroll-to-section"><a href="#courses">Category</a></li>
                         
                          <li class="scroll-to-section"><a href="#testimonials">Testimonials</a></li> 
                          <li class="scroll-to-section"><a href="#contact-section">Contact Us</a></li> 
                      </ul>        
                      <a class='menu-trigger'>
                          <span>Menu</span>
                      </a>
                      <!-- ***** Menu End ***** -->
                  </nav>
              </div>
          </div>
      </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <!-- ***** Main Banner Area Start ***** -->
  <section class="main-banner" id="top">
    <div class="container">
      <div class="row mb-2">
        <div class="col-lg-6 align-self-center">
         <div class="header-text">
    <h6>Welcome to ETIOP</h6>
    <h2>Everything in One <em>Place</em></h2>
    <p class="mb-5">
        ETIOP is your one-stop platform for accessing government services, private sector resources, and public utilities.  
        Whether you need important updates, digital documents, or seamless service requests, we’ve got you covered.  
        Experience convenience like never before, all in one place!
    </p>
    <div class="main-button-gradient">
        <div class="">
            <a href="https://play.google.com/store/apps/details?id=com.atc.etiop" target="_blank">
                <img src="assets/images/playstore.png" alt="Play Store" style="width: 20px; height: 20px; vertical-align: middle; margin-right: 5px;">
                Download App
            </a>
        </div>
    </div>
</div>

        </div>
        <div class="col-lg-6">
          <div class="right-image">
            <img src="assets/images/home2.png" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ***** Main Banner Area End ***** -->
<?php
$getServices = DB::table('subcategories')
    ->inRandomOrder() // Get random order
    ->limit(10)       // Limit to 10 records
    ->get();

?>
  <section class="services" id="services">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading">
            <h6>Our Services</h6>
            <h4>Provided <em>Services</em></h4>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="owl-service-item owl-carousel">
              @foreach($getServices as $temp)
            <div class="item">
              <div class="service-item">
                <div class="icon">
                  <img src="{{asset($temp->subcategory_image)}}" alt="" width="200px" height="80px">
                </div>
                <h4>{{$temp->subcategory_name}}</h4>
              </div>
            </div>
            @endforeach
           
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="our-courses" id="courses">
    <div class="container">
      <div class="row">
       <div class="col-lg-6 offset-lg-3">
    <div class="section-heading">
        <h6>OUR CATEGORIES</h6>
        <h4>Explore <em>Essential Services</em></h4>
        <p>Find information on government offices, private organizations, public utilities, transport hubs, business resources, and more – all in one place.</p>
    </div>
</div>

        <div class="col-lg-12">
          <div class="naccs">
            <div class="tabs">
              <div class="row">
                <div class="col-lg-3">
                  <div class="menu">
                    <div class="active gradient-border"><span>Government</span></div>
                    <div class="gradient-border"><span>Private</span></div>
                    <div class="gradient-border"><span>Public</span></div>
                  </div>
                </div>
                <div class="col-lg-9">
                  <ul class="nacc">
                    <li class="active">
                      <div>
                        <div class="left-image">
                          <img src="assets/images/govt.png" alt="" width="400px" height="363px">
                          
                        </div>
                        <div class="right-content">
    <h4>Government</h4>
    <p>
        The <strong>Government</strong> category provides essential details about various government offices, including office names, addresses, and contact information. 
        Whether you need assistance with legal documents, taxation, welfare schemes, or other administrative services, this section ensures quick and easy access to the right resources.
        <br><br>
        Stay informed and connected with government resources, helping citizens navigate public services effortlessly.
    </p>
    
</div>

                      </div>
                    </li>
                    <li>
                      <div>
                        <div class="left-image">
                          <img src="assets/images/private.png" alt="" width="400px" height="363px">
                     
                        </div>
                        <div class="right-content">
                          <h4>Private</h4>
                          <p>
        The <strong>Private</strong> category provides valuable insights into private organizations, businesses, and corporate services. 
        Find details about company offices, business hubs, corporate headquarters, and essential resources related to the private sector. 
        Whether you’re looking for job opportunities, professional services, or private sector regulations, this section ensures easy access to relevant information.
        <br><br>
        Stay informed about leading private firms, business networks, and career opportunities to help you connect with the right resources.
    </p>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div>
                        <div class="left-image">
                          <img src="assets/images/public.png" alt="" width="400px" height="363px">
                         
                        </div>
                        <div class="right-content">
                          <h4>Public</h4>
                            <p>
        The <strong>Public</strong> category provides essential information about public services, including bus stands, railway stations, parks, libraries, and other community resources. 
        Whether you need details about transportation hubs, public amenities, or government-operated facilities, this section helps you easily access important locations.
        <br><br>
        Stay informed about nearby public utilities, transportation schedules, and services that contribute to a well-connected and accessible community.
    </p> 
                        </div>
                      </div>
                    </li>
                  
                    </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<section class="simple-cta">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 offset-lg-1">
                <div class="left-image">
                    <img src="assets/images/about.webp" alt="ETIOP Services">
                </div>
            </div>
            <div class="col-lg-5 align-self-center">
                <h6>Find Everything You Need!</h6>
                <h4>Government, Private & Public Services in One Place</h4>
                <p>
                    Looking for government offices, private sector services, or public utilities? 
                    ETIOP makes it easy to access important information like business hubs, transport facilities, job opportunities, and much more – all in one place!
                </p>
               
            </div>
        </div>
    </div>
</section>
<section class="testimonials" id="testimonials">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading">
            <h6>Testimonials</h6>
            <h4>What Our Users <em>Say</em></h4>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="owl-testimonials owl-carousel" style="position: relative; z-index: 5;">
            <div class="item">
              <p>“ETIOP has made my life so much easier! From finding government offices to private service providers, everything is in one place.”</p>
              <h4>Amit Sharma</h4>
              <span>Business Consultant</span>
              <img src="assets/images/quote.png" alt="">
            </div>
            <div class="item">
              <p>“I used to struggle finding reliable information about public services. Thanks to ETIOP, I can access everything I need in just a few clicks.”</p>
              <h4>Neha Verma</h4>
              <span>Freelancer</span>
              <img src="assets/images/quote.png" alt="">
            </div>
            <div class="item">
              <p>“A one-stop solution for all essential services. I found my nearest government office and also booked a private service seamlessly!”</p>
              <h4>Rahul Mehta</h4>
              <span>Software Engineer</span>
              <img src="assets/images/quote.png" alt="">
            </div>
            <div class="item">
              <p>“ETIOP is a game changer! Whether it's transport details, office locations, or contact information, it has everything in one place.”</p>
              <h4>Sneha Kapoor</h4>
              <span>Entrepreneur</span>
              <img src="assets/images/quote.png" alt="">
            </div>
            <div class="item">
              <p>“Finding government and private services used to be a hassle. ETIOP has simplified everything, making information accessible instantly!”</p>
              <h4>Vikas Patel</h4>
              <span>Marketing Professional</span>
              <img src="assets/images/quote.png" alt="">
            </div>
            <div class="item">
              <p>“ETIOP is the ultimate platform for accessing vital resources effortlessly. The user-friendly interface makes navigation smooth and easy.”</p>
              <h4>Priya Nair</h4>
              <span>Graphic Designer</span>
              <img src="assets/images/quote.png" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
</section>



<section class="contact-us text-center" id="contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <form id="contact" action="{{ route('submit.enquiry') }}" method="post" class="mx-auto">
                    @csrf
                    <div class="section-heading">
                        <h6>Contact us</h6>
                        <h4>Get in <em>Touch</em></h4>
                        <p>Have questions or need assistance? We're here to help! Reach out for inquiries about government services, private sector resources, or public utilities.</p>
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="name" id="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    
                    <div class="mb-3">
                        <input type="number" name="phone_no" id="number" class="form-control" placeholder="Your Mobile Number" required>
                    </div>
                    
                    <div class="mb-3">
                        <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    
                    <div class="mb-3">
                        <textarea name="message" id="message" class="form-control" placeholder="Your Message" required></textarea>
                    </div>
                    
                    <button type="submit" class="main-gradient-button btn btn-primary">Send Message</button>
                </form>

                @if(Session::get('success'))
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            Swal.fire({
                                icon: "success",
                                title: "Message Sent!",
                                text: "{{ Session::get('success') }}",
                                confirmButtonColor: "#3085d6"
                            });
                        });
                    </script>
                @endif

                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </div>

            <div class="col-lg-12 mt-4">
                <p class="copyright">
                    Copyright © 2025 ETIOP - A Unit of ETIOP Pvt Ltd. All Rights Reserved. 
                    <br>Design By: <a rel="sponsored" href="https://acttconnect.com" target="_blank">ACT T CONNECT</a><br>
                   <a href="{{url('privacy-policy')}}"> Privacy Policy </a> |  <a href="{{url('terms-condition')}}"> Terms & Conditions </a> | <a href="{{url('contact-us')}}"> Contact Us </a>
                </p>
            </div>
        </div>
    </div>
</section>


  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/video.js"></script>
    <script src="assets/js/slick-slider.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
        //according to loftblog tut
        $('.nav li:first').addClass('active');

        var showSection = function showSection(section, isAnimate) {
          var
          direction = section.replace(/#/, ''),
          reqSection = $('.section').filter('[data-section="' + direction + '"]'),
          reqSectionPos = reqSection.offset().top - 0;

          if (isAnimate) {
            $('body, html').animate({
              scrollTop: reqSectionPos },
            800);
          } else {
            $('body, html').scrollTop(reqSectionPos);
          }

        };

        var checkSection = function checkSection() {
          $('.section').each(function () {
            var
            $this = $(this),
            topEdge = $this.offset().top - 80,
            bottomEdge = topEdge + $this.height(),
            wScroll = $(window).scrollTop();
            if (topEdge < wScroll && bottomEdge > wScroll) {
              var
              currentId = $this.data('section'),
              reqLink = $('a').filter('[href*=\\#' + currentId + ']');
              reqLink.closest('li').addClass('active').
              siblings().removeClass('active');
            }
          });
        };

        $('.main-menu, .responsive-menu, .scroll-to-section').on('click', 'a', function (e) {
          e.preventDefault();
          showSection($(this).attr('href'), true);
        });

        $(window).scroll(function () {
          checkSection();
        });
    </script>
</body>

</html>