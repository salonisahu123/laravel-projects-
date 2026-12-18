<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Enquiry</title>

  <!-- ✅ Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Animate.css (optional) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    /* ====== Student Enquiry Section ====== */
    .student-enquiry-wrap {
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

    .enquiry-form .form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      transition: all 0.3s ease;
    }

    .enquiry-form .form-control:focus {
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
      .student-enquiry-wrap {
        padding: 60px 20px;
      }
      .section-title {
        text-align: center;
      }
      .enquiry-form {
        margin-top: 20px;
      }
    }
  </style>
</head>
<body>

<x-header />

  <!-- ✅ Student Enquiry Section -->
  <section class="pt-80 student-enquiry-wrap">    
    <div class="theme-container container">  
      <div class="row align-items-center">

        <!-- ===== Left Image ===== -->
        <div class="col-md-6 text-center mb-4 mb-md-0">
          <img src="{{ asset('frontend/images/student-enquiry.jpg') }}" 
               alt="Student Enquiry" 
               class="img-fluid wow animate__fadeInLeft rounded-4 shadow-sm"
               style="max-width: 85%; border-radius: 16px;">
        </div>

        <!-- ===== Right Form ===== -->
        <div class="col-md-6 wow animate__fadeInRight">   
          <h2 class="section-title pb-10">
            Student Enquiry Form
          </h2>
          <p class="fs-16">
            Fill out this form to enquire about our courses, schedules, and admission details. 
            Our team will get in touch with you soon.
          </p>

          <div class="enquiry-form mt-4">
              @if (session('success'))
  <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

          
<form class="row g-3" action="{{ route('students.storeStudentEnquiry') }}" method="POST">
    @csrf

    <!-- Full Name -->
    <div class="form-group col-sm-12">
        <label class="form-label font-weight-bold">Full Name:</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name" required>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Parents Name -->
    <div class="form-group col-sm-12">
        <label class="form-label font-weight-bold">Parents Name:</label>
        <input type="text" name="parent_name" class="form-control @error('parent_name') is-invalid @enderror" value="{{ old('parent_name') }}" placeholder="Enter parents name" required>
        @error('parent_name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="form-group col-sm-12">
        <label class="form-label font-weight-bold">Email:</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter email address" required>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- City / Address -->
    <div class="form-group col-sm-12">
        <label class="form-label font-weight-bold">City:</label>
        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="Enter your city" required>
        @error('address')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Phone Number -->
    <div class="form-group col-sm-12">
        <label class="form-label font-weight-bold">Phone Number:</label>
        <input type="tel" name="phone_no" class="form-control @error('phone_no') is-invalid @enderror" value="{{ old('phone_no') }}" placeholder="Enter phone number" required>
        @error('phone_no')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Message (Max 100 Characters) -->
    <div class="form-group col-sm-12">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label font-weight-bold mb-0">Message:</label>
            <span class="text-muted small" id="message-char-count">0 / 100</span>
        </div>
        <textarea 
            name="message" 
            id="student-enquiry-message"
            class="form-control @error('message') is-invalid @enderror" 
            rows="3"
            maxlength="100"
            placeholder="Enter your message here (maximum 100 characters)..."
        >{{ old('message') }}</textarea>
        <small class="text-muted">Maximum length is 100 characters.</small>
        
        @error('message')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12 text-end mt-4">
        <button type="submit" class="btn btn-primary btn-lg px-4">Submit Enquiry</button>
    </div>
</form>


          </div>
        </div>
      </div>
    </div>
  </section>

<x-footer />

  <!-- ✅ WOW.js Script (optional) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
  <script> new WOW().init(); </script>

<!-- Bootstrap Bundle with Popper (must come after content) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var msgInput = document.getElementById('student-enquiry-message');
    var charCount = document.getElementById('message-char-count');
    if (msgInput && charCount) {
        var updateCount = function () {
            var len = msgInput.value.length;
            charCount.textContent = len + ' / 100';
            if (len >= 100) {
                charCount.classList.add('text-danger');
            } else {
                charCount.classList.remove('text-danger');
            }
        };
        msgInput.addEventListener('input', updateCount);
        updateCount();
    }
});
</script>

</body>

</html>