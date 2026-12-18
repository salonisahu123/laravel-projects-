<!DOCTYPE html>
<html lang="en">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<body>

<x-header />

  <style>
/* ====== Banner Section ====== */
.contact-banner {
  background: url({{asset('frontend/images/banners/b1.jpg')}}) center/cover no-repeat;
  color: #fff;
  text-align: center;
  padding: 180px 20px;
  position: relative;
  margin-top: 60px;
  border-radius: 0;
  overflow: hidden;
}

/* Elegant dark overlay with gradient */
.contact-banner::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.3) 100%);
  z-index: 0;
}

/* Heading Style */
.contact-banner h1 {
  position: relative;
  font-size: 52px;
  font-weight: 600;
  letter-spacing: 1px;
  line-height: 1.2;
  color: #fff;
  z-index: 1;
     font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
  animation: fadeInDown 1s ease forwards;
}

/* Subtext or tagline under heading */
.contact-banner p {
  position: relative;
  color: #f1f1f1;
  font-size: 18px;
  font-weight: 400;
  max-width: 700px;
  margin: 10px auto 0;
  z-index: 1;
  line-height: 1.6;
  animation: fadeInUp 1.2s ease forwards;

      font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
}

/* Light glow line below heading */
.contact-banner .underline {
  width: 80px;
  height: 3px;
  background: #f7c14b;
  margin: 20px auto 0;
  border-radius: 10px;
  z-index: 1;
  position: relative;
  animation: glowLine 2s infinite alternate;
}

/* Animations */
@keyframes fadeInDown {
  from {
    transform: translateY(-20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

@keyframes fadeInUp {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

@keyframes glowLine {
  from {
    box-shadow: 0 0 5px #f7c14b;
  }
  to {
    box-shadow: 0 0 20px #f7c14b;
  }
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
  .contact-banner {
    padding: 100px 20px;
  }

  .contact-banner h1 {
    font-size: 36px;
  }

  .contact-banner p {
    font-size: 16px;
  }
}


    /* Contact Info Section */
    .contact-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      background: #f8f3ed;
      padding: 60px 10%;
      align-items: flex-start;
    }

    .contact-info {
      flex: 1 1 45%;
    }

    .contact-info h5 {
     font-family: "League Spartan", "Roboto", system-ui, -apple-system, "Segoe UI", sans-serif !important;
    font-weight: 700 !important;
    margin: 0 !important;
    line-height: 1.05 !important;
    font-size: 20px !important;
    letter-spacing: -0.5px !important;
    color: #3b2a18 !important;
    text-transform: none !important;
    margin-bottom: 8px !important;
    -webkit-font-smoothing: antialiased !important;
    }

    .contact-info h2 {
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

    .contact-info p {
      font-size: 15px;
      color: #555;
      margin-bottom: 25px;
      line-height: 1.7;
          font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
    }

    .contact-details {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      font-size: 14px;
      color: #333;
    }

    .contact-details div {
      min-width: 200px;
    }

    .contact-details strong {
      display: block;
      font-weight: 600;
      margin-bottom: 5px;
    }

    /* Map */
    .map-container {
      flex: 1 1 45%;
      min-width: 300px;
    }

    iframe {
      width: 100%;
      height: 300px;
      border: 0;
      border-radius: 5px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    @media(max-width: 900px) {
      .contact-section {
        flex-direction: column;
        padding: 40px 20px;
      }
      .map-container {
        margin-top: 40px;
      }
    }
    
    /**/
    
     .get-in-touch {
    background: #f6f1e8;
    text-align: center;
    padding: 20px 20px;
    font-family: "Poppins", serif;
  }

  .get-in-touch .sub-title {
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1.2px;
    color: #555;
    margin-bottom: 10px;
  }

  .get-in-touch .main-title {
    font-size: 36px;
    font-weight: 600;
    color: #2b2119;
    margin-bottom: 15px;
  }

  .get-in-touch .desc {
    color: #666;
    font-size: 15px;
    max-width: 650px;
    margin: 0 auto 50px;
    line-height: 1.7;
  }

  .contact-form {
    background: #fcf7f1;
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 50px;
    border-radius: 10px;
    text-align: left;
  }

  .form-row {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
  }

  .form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    margin-bottom: 25px;
  }

  .form-group.full-width {
    width: 100%;
  }

  label {
    font-size: 13px;
    color: #222;
    font-weight: 600;
    margin-bottom: 8px;
  }

  input,
  textarea {
    border: none;
    border-bottom: 1px solid #aaa;
    background: transparent;
    padding: 6px 0;
    font-size: 14px;
    color: #333;
    outline: none;
  }

  input:focus,
  textarea:focus {
    border-color: #000;
  }

  textarea {
    resize: none;
  }

  .btn-wrap {
    text-align: center;
    margin-top: 30px;
  }

  .submit-btn {
    background: #2b2119;
    color: #fff;
    border: none;
    padding: 14px 50px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
  }

  .submit-btn:hover {
    background: #000;
  }

  @media(max-width: 768px) {
    .contact-form {
      padding: 30px 20px;
    }

    .form-row {
      flex-direction: column;
      gap: 0;
    }
  }
  
  /**/
  
    .faq-section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 80px;
      gap: 60px;
      background-color: #fdf6ed;
    }

    .faq-image {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .faq-image img {
      width: 100%;
      max-width: 500px;
      border-radius: 10px;
      object-fit: cover;
      height:400px;
    }

    .faq-content {
      flex: 1;
    }

    .faq-content small {
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 1px;
      color: #7a7264;
      font-size: 12px;
    }

    .faq-content h2 {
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

    .accordion {
      background-color: #f9f3ea;
      border: none;
      border-radius: 6px;
      margin-bottom: 10px;
      padding: 15px 20px;
      font-size: 15px;
      font-weight: 500;
      color: #4a4a4a;
      width: 100%;
      text-align: left;
      cursor: pointer;
      position: relative;
      font-family: 'Inter', sans-serif;
      transition: background-color 0.3s ease;
          font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
    }

    .accordion:hover {
      background-color: #f3ece2;
    }

    .accordion::after {
      content: '+';
      font-weight: bold;
      font-size: 18px;
      position: absolute;
      right: 20px;
      top: 14px;
      color: #444;
      transition: transform 0.3s;
    }

    .accordion.active::after {
      content: '-';
    }

    .panel {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      background-color: #fdf6ed;
      padding: 0 20px;
    }

    .panel p {
      padding: 10px 0 15px;
      color: #5a5a5a;
      font-size: 15px;
      line-height: 1.6;
          font-family: "PT Sans", "Roboto", sans-serif !important;
    font-weight: 400 !important;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .faq-section {
        flex-direction: column;
        padding: 40px 20px;
      }

      .faq-image img {
        max-width: 100%;
      }

      .faq-content h2 {
        font-size: 28px;
        text-align: center;
      }
    }
  /**/
  
  
  /* ===== Enhanced Mobile View Styling ===== */
@media (max-width: 768px) {

  /* ===== Banner Section ===== */
  .contact-banner {
    padding: 120px 15px;
    margin-top: 50px;
    background-position: center;
  }

  .contact-banner h1 {
    font-size: 32px;
    line-height: 1.3;
  }

  .contact-banner p {
    font-size: 15px;
    margin-top: 8px;
    line-height: 1.6;
    padding: 0 10px;
  }

  .contact-banner .underline {
    width: 60px;
    height: 3px;
    margin-top: 15px;
  }

  /* ===== Contact Info Section ===== */
  .contact-section {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 50px 25px;
  }

  .contact-info {
    flex: 1 1 100%;
    margin-bottom: 35px;
  }

  .contact-info h2 {
    font-size: 26px;
    margin-bottom: 15px;
  }

  .contact-info p {
    font-size: 14px;
    margin-bottom: 20px;
  }

  .contact-details {
    flex-direction: column;
    align-items: center;
    gap: 25px;
  }

  .contact-details div {
    text-align: center;
  }

  .map-container {
    flex: 1 1 100%;
    width: 100%;
  }

  iframe {
    height: 250px;
    border-radius: 8px;
  }

  /* ===== Get In Touch Section ===== */
  .get-in-touch {
    padding: 50px 20px;
  }

  .get-in-touch .main-title {
    font-size: 28px;
    margin-bottom: 12px;
  }

  .get-in-touch .desc {
    font-size: 14px;
    margin-bottom: 30px;
    padding: 0 10px;
  }

  .contact-form {
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
  }

  .form-row {
    flex-direction: column;
    gap: 0;
  }

  .form-group {
    width: 100%;
  }

  .submit-btn {
    width: 100%;
    padding: 14px;
    border-radius: 30px;
    font-size: 15px;
  }

  /* ===== FAQ Section ===== */
  .faq-section {
    flex-direction: column;
    gap: 30px;
    padding: 50px 20px;
    text-align: center;
  }

  .faq-content {
    width: 100%;
  }

  .faq-content small {
    font-size: 11px;
  }

  .faq-content h2 {
    font-size: 26px;
    margin-bottom: 20px;
  }

  .accordion {
    font-size: 14px;
    padding: 14px 18px;
    border-radius: 8px;
  }

  .panel {
    padding: 0 15px;
  }

  .panel p {
    font-size: 14px;
    line-height: 1.6;
  }

  .faq-image {
    order: -1;
  }

  .faq-image img {
    height: 280px;
    width: 100%;
    border-radius: 10px;
    object-fit: cover;
  }
}
div small {
  display: block;
  color: #666;
  font-size: 0.9em;
  line-height: 1.4;
}


  </style>
</head>

<body>


<!-- Banner -->
<section class="contact-banner">
  <h1>Contact Us</h1>

</section>

<!-- Contact Info -->
<section class="contact-section">
  <div class="contact-info">
    <h5>Find Us</h5>
    <h2>Veerangna Chess Academy</h2>
    <p>Veerangna Chess Academy: Learn, play, and master chess with expert coaching.</p>
    <div class="contact-details">
      <div>
      <!--  <strong>Address</strong>-->
      <!--  A52, Sanfran Ashok Valley, Jhansi- 284128-->
      <!--</div>-->

   <div>
  <strong>Phone:</strong>
  <a href="tel:+919198565336">+91 9198565336</a><br>

</div>
</br>
      <div>
        <strong>Email</strong>
     veerangnachessacademy@gmail.com
      </div>
    </div>
  </div>

</section>


<!---->

<!-- Get in Touch Section -->
<section class="get-in-touch">
  <div class="container">
    <h5 class="sub-title">Get in Touch</h5>
    <h2 class="main-title">Let’s Make the Next Move Together</h2>
    <p class="desc">
      Have questions about our events, classes, or membership? We’d love to hear from you! 
      Reach out to us anytime, and our team will be happy to help you.
    </p>

<form class="contact-form" action="{{ route('students.storeStudentEnquiry') }}" method="POST">
    @csrf

    <div class="form-row">
        <div class="form-group">
            <label>Full Name*</label>
            <input 
                type="text" 
                name="name" 
                placeholder="Enter Full Name" 
                value="{{ old('name') }}" 
                class="@error('name') is-invalid @enderror" 
                required
            >
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
           <div class="form-group">
            <label>Parents Name*</label>
            <input 
                type="text" 
                name="parent_name" 
                placeholder="Enter Parents Name" 
                value="{{ old('parent_name', old('father_name')) }}" 
                class="@error('parent_name') is-invalid @enderror" 
                required
            >
            @error('parent_name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>City*</label>
            <input 
                type="text" 
                name="city" 
                placeholder="Your City" 
                value="{{ old('city') }}" 
                class="@error('city') is-invalid @enderror" 
                required
            >
            @error('city')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Email*</label>
            <input 
                type="email" 
                name="email" 
                placeholder="example@mail.com" 
                value="{{ old('email') }}" 
                class="@error('email') is-invalid @enderror" 
                required
            >
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone*</label>
            <input 
                type="tel" 
                name="phone_no" 
                placeholder="Enter Mobile No" 
                value="{{ old('phone_no') }}" 
                class="@error('phone_no') is-invalid @enderror" 
                required
            >
            @error('phone_no')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group full-width">
        <label>Message (Max 100 Characters)</label>
        <textarea 
            name="message" 
            rows="3" 
            maxlength="100"
            placeholder="Type your message (max 100 chars)..." 
            class="@error('message') is-invalid @enderror"
        >{{ old('message') }}</textarea>
        @error('message')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="btn-wrap">
        <button type="submit" class="submit-btn">Submit Form</button>
    </div>
</form>

  </div>
</section>


<!---->


<section class="faq-section">
  <div class="faq-image">
    <img src="https://static.vecteezy.com/system/resources/thumbnails/071/523/064/small_2x/two-chess-kings-face-off-on-a-dark-chessboard-symbolizing-competition-strategy-and-the-tension-of-a-critical-game-photo.jpg" alt="Chess">
  </div>

  <div class="faq-content">
    <small>FAQs</small>
    <h2>Frequently Asked<br>Questions</h2>

    <button class="accordion">What is the suitable age to start learning chess?</button>
    <div class="panel">
      <p>Children as young as 5 years old can start learning chess.</p>
    </div>

    <button class="accordion">Who are the coaches at Veerangna Chess Academy?</button>
    <div class="panel">
      <p>Our coaches are FIDE-rated (preferred 1600+ rating) and highly experienced. They are passionate professionals who focus on each student’s growth and tournament preparation.</p>
    </div>

    <button class="accordion">Do you offer online chess classes?</button>
    <div class="panel">
      <p>Yes! We conduct live online classes with small batches (8–10 students) to ensure personalized learning and interaction.</p>
    </div>

    <button class="accordion">Which online platform do you use to conduct classes?</button>
    <div class="panel">
      <p>We conduct our online classes through trusted and easy-to-use platforms like Zoom, Google Meet, and Microsoft Teams — ensuring smooth audio, video, and interactive learning for every student.</p>
    </div>

    <button class="accordion">Do students get to participate in tournaments?</button>
    <div class="panel">
      <p>Yes! We regularly organize internal tournaments, practice matches, and help students register for FIDE-rated events.</p>
    </div>

    <button class="accordion">Can I take a trial class before joining?</button>
    <div class="panel">
      <p>Yes! We offer a free demo class so you can experience our teaching style before enrolling.</p>
    </div>

    <button class="accordion">What makes Veerangna Chess Academy different?</button>
    <div class="panel">
      <p>
        • Small batches (8–10 students)<br>
        • Experienced international FIDE-rated coaches<br>
        • Regular tournaments and assignments<br>
        • Affordable fee structure<br>
        • Focus on both fun and skill-building
      </p>
    </div>
  </div>
</section>

<x-footer />
  <script>
    const accordions = document.querySelectorAll('.accordion');
    accordions.forEach(acc => {
      acc.addEventListener('click', function () {
        this.classList.toggle('active');
        const panel = this.nextElementSibling;
        if (panel.style.maxHeight) {
          panel.style.maxHeight = null;
        } else {
          panel.style.maxHeight = panel.scrollHeight + "px";
        }
      });
    });
  </script> 



<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
