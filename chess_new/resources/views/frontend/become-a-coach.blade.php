<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Become a Coach</title>

  <!-- ✅ Bootstrap (Optional, if not already included) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ✅ Animate.css + WOW.js (Optional for animation effects) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    /* ====== Become a Coach Section ====== */
    .become-coach-wrap {
      background: #f8f9fb;
          margin-top: 45px;
      padding: 80px 0;
    }

    .section-title {
      font-size: 32px;
      font-weight: 700;
      text-transform: capitalize;
      color: #222;
    }

    .fs-16 {
      font-size: 16px;
      color: #555;
      line-height: 1.7;
    }

    .title-2 {
      font-weight: 600;
      font-size: 15px;
      text-transform: capitalize;
      color: #333;
      margin-bottom: 5px;
    }

    .coach-form .form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      transition: all 0.3s ease;
    }

    .coach-form .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 0 6px rgba(37, 117, 252, 0.2);
    }

    .btn-primary {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      border: none;
      border-radius: 10px;
      padding: 12px 28px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
      transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .become-coach-wrap {
        padding: 60px 20px;
      }
      .section-title {
        text-align: center;
      }
      .coach-form {
        margin-top: 20px;
      }
    }
  </style>
</head>
<body>
<x-header />

  <!-- ✅ Become a Coach Section -->
  <section class="pt-80 become-coach-wrap">    
    <div class="theme-container container">  
      <div class="row align-items-center">

        <!-- ===== Left Image ===== -->
        <div class="col-md-6 text-center mb-4 mb-md-0">
          <img src="https://cdn-icons-png.flaticon.com/512/2920/2920044.png" 
               alt="Become a Coach" 
               class="img-fluid"
               style="max-width: 80%;">
        </div>

        <!-- ===== Right Form ===== -->
        <div class="col-md-6">   
          <h2 class="section-title pb-10">
            Become a Coach
          </h2>
          <p class="fs-16">
            Join our network of professional coaches and help others achieve their goals. 
            Share your experience and get rewarded for your time and knowledge.
          </p>

          <div class="coach-form mt-4">
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form class="row g-3" action="{{ route('coach.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="form-group col-sm-12">
            <label>Full Name:</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>

          <div class="form-group col-sm-12">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="form-group col-sm-12">
            <label>Phone Number:</label>
            <input type="tel" name="phone" class="form-control" required>
          </div>

         

          <div class="form-group col-sm-6">
            <label>Current City & Country:</label>
            <input type="text" name="city_country" class="form-control" required>
          </div>

          <div class="form-group col-sm-6">
            <label>Education Qualification:</label>
            <input type="text" name="qualification" class="form-control" required>
          </div>

          <div class="form-group col-sm-6">
            <label>FIDE ID:</label>
            <input type="text" name="fide_id" class="form-control" required>
          </div>

          <div class="form-group col-sm-6">
            <label>FIDE Rating:</label>
            <input type="number" name="rating" class="form-control" required>
          </div>
          
           <div class="form-group col-sm-6">
            <label>Years of Experience:</label>
            <input type="number" name="experience" class="form-control" required>
          </div>

          <div class="form-group col-sm-6">
            <label>Hourly Charges (₹):</label>
            <input type="number" name="charges" class="form-control" required>
          </div>

          <div class="form-group col-sm-12">
            <label>Upload Your Curriculum Vitae (PDF):</label>
            <input type="file" name="cv" class="form-control" accept=".pdf" required>
          </div>
  <!-- ✅ Terms and Conditions Checkbox -->
  <div class="form-group col-sm-12 mt-3">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="agree_terms" required>
      <label class="form-check-label" for="agree_terms">
        I agree to the 
        <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">
          Terms & Conditions
        </a>
      </label>
    </div>
  </div>

          <div class="form-group col-sm-12 text-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-4">Submit</button>
          </div>
        </form>


          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ✅ Terms & Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="termsModalLabel">Coach Terms & Conditions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <ol>
          <li>The Coach shall conduct online chess lessons for students as per the Academy’s schedule.</li>
          <li>The Coach must maintain professional behaviour, punctuality, and discipline during classes.</li>
          <li>The Coach shall follow the Academy’s teaching syllabus, policies, and guidelines.</li>
          <li>The Coach shall not use offensive, abusive, or inappropriate language or behaviour.</li>
          <li>Payment shall be made within 5 days after month completion as per the agreed rate per hour / per session.</li>
          <li>The Coach shall not demand fees directly from students.</li>
          <li>The Coach shall not disclose or share student details, contact information, or Academy materials to third parties.</li>
          <li>The Coach needs to make his/her own study material including exercises and assignments.</li>
          <li>Teaching material, syllabus, and resources provided by the Academy remain the intellectual property of the Academy.</li>
          <li>Recorded classes will be the property of the Academy.</li>
          <li>The Coach shall maintain a respectful and encouraging environment for students.</li>
          <li>Discrimination, harassment, or misconduct of any kind will not be tolerated.</li>
          <li>The Academy reserves the right to terminate the Coach’s engagement for unprofessional behaviour.</li>
          <li>The Coach is responsible for maintaining stable internet connectivity, webcam, microphone, and chess software required for online teaching.</li>
          <li>The Academy shall not be liable for class disruptions due to the Coach’s technical issues.</li>
          <li>The Coach shall comply with applicable laws, including child safety and online teaching regulations.</li>
          <li>This Agreement does not create an employer-employee relationship; the Coach is considered an independent contractor.</li>
          <li>If you are unable to conduct a scheduled class for any reason, you must inform us at least 24 hours in advance.</li>
          <li>Either party may terminate this agreement with a written notice (Coach: 15 days; Academy: 1 day).</li>
        </ol>
        <p class="mt-3">
          By applying and/or working as a coach with the Academy, you acknowledge that you have read, understood, and agreed to these Terms & Conditions.
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<x-footer />
  <!-- ✅ WOW.js Script (optional for animation) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
  <script>
    new WOW().init();
  </script>

</body>
</html>
