  <!-- Sticky Enquiry Panel Trigger -->
  <button class="enquiry-sticky-btn" id="enquiry-sticky-btn" onclick="openEnquiryModal()">ENQUIRY NOW</button>

  <!-- Sliding Enquiry Form Modal -->
  <div class="modal-overlay" id="enquiry-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Admissions Enquiry 2026-2027</h3>
        <button class="modal-close" id="enquiry-modal-close" onclick="closeEnquiryModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="sticky-enquiry-form" action="{{ route('enquiries.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label for="enquiry-name">Applicant Name *</label>
            <input type="text" id="enquiry-name" name="student_name" class="form-control" placeholder="Enter Full Name" required>
          </div>
          <div class="form-group">
            <label for="enquiry-phone">Contact Mobile Number *</label>
            <input type="tel" id="enquiry-phone" name="phone" class="form-control" placeholder="Enter 10-Digit Mobile" required pattern="[0-9]{10}">
          </div>
          <div class="form-group">
            <label for="enquiry-email">Email Address *</label>
            <input type="email" id="enquiry-email" name="email" class="form-control" placeholder="Enter email" required>
          </div>
          <div class="form-group">
            <label for="enquiry-branch">Course of Interest *</label>
            <select id="enquiry-branch" name="course_name" class="form-control" required>
              <option value="">Select Course</option>
              @forelse($globalCourses ?? [] as $gCourse)
                <option value="{{ $gCourse->short_name }}">{{ $gCourse->name }} ({{ $gCourse->short_name }}) - {{ $gCourse->duration_years }} Years</option>
              @empty
                <option value="D.Pharm">Diploma in Pharmacy (D.Pharm) - 2 Years</option>
                <option value="B.Pharm">Bachelor of Pharmacy (B.Pharm) - 4 Years</option>
              @endforelse
            </select>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Submit Enquiry Request</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Floating WhatsApp Widget -->
  <a href="https://wa.me/919889032645" class="whatsapp-widget" target="_blank" aria-label="Chat with Admissions on WhatsApp">
    <svg class="whatsapp-icon" viewBox="0 0 24 24">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.451 5.402.002 9.795-4.382 9.797-9.77.002-2.607-1.01-5.059-2.85-6.899-1.84-1.84-4.293-2.853-6.903-2.853-5.407 0-9.8 4.385-9.802 9.77-.001 1.552.41 3.069 1.19 4.436L1.87 21.053l4.777-1.249zm11.387-5.464c-.307-.153-1.815-.896-2.096-.998-.281-.102-.485-.153-.689.153-.204.307-.79.998-.97 1.203-.18.204-.359.228-.666.076-.307-.152-1.297-.477-2.471-1.523-.914-.816-1.53-1.824-1.71-2.131-.18-.307-.019-.473.134-.625.137-.136.307-.359.461-.539.153-.18.204-.307.307-.512.102-.204.051-.384-.025-.537-.076-.153-.689-1.662-.944-2.277-.249-.6-.508-.518-.689-.527-.18-.009-.384-.01-.588-.01-.204 0-.537.076-.817.384-.281.307-1.073 1.05-1.073 2.56 0 1.51 1.1 2.969 1.253 3.174.153.204 2.164 3.306 5.241 4.636.732.316 1.302.505 1.747.646.736.234 1.408.201 1.94.121.592-.089 1.815-.741 2.071-1.455.255-.714.255-1.326.18-1.455-.076-.128-.281-.204-.588-.357z" />
    </svg>
  </a>
