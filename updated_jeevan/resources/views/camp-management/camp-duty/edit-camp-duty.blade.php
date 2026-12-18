<style>
.fa {
  color: #fff;
}

</style>


<body>

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
      <x-header />
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
      <x-sidebar />
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
   
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
 <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Camp Duty</h3>
<form id="campCheckpointForm" method="POST" action="{{ route('camps.duty.update', ['company' => $company, 'id' => $campDuty->id]) }}">
    @csrf
    @method('PUT')

    <!-- Camp & Technician Selection -->
<div class="row mb-4">
    <div class="form-group col-md-4">
        <label>Camp Name <span class="text-danger">*</span></label>
        <select class="form-control @error('camp_name') is-invalid @enderror" id="campSelect" name="camp_name" required>
            <option value="">-- Select Camp --</option>
            @foreach($camps as $camp)
                <option value="{{ $camp->camp_name }}" 
                        data-id="{{ $camp->id }}"
                        data-organiser="{{ $camp->organiser_name }}"
                        data-date="{{ $camp->camp_date ? \Carbon\Carbon::parse($camp->camp_date)->format('d M Y') : '' }}"
                        {{ (old('camp_id', $campDuty->camp_id) == $camp->id || old('camp_name', $campDuty->camp_name) == $camp->camp_name) ? 'selected' : '' }}>
                    {{ $camp->camp_name }}
                </option>
            @endforeach
        </select>
        @error('camp_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
        <input type="hidden" name="camp_id" id="campId" value="{{ old('camp_id', $campDuty->camp_id) }}">
    </div>

    <div class="form-group col-md-4">
        <label>Organiser Name <span class="text-danger">*</span></label>
        <input class="form-control @error('organiser_name') is-invalid @enderror" 
               id="organiserName"
               name="organiser_name" 
               value="{{ old('organiser_name', $campDuty->organiser_name) }}" 
               readonly>
        @error('organiser_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group col-md-4">
        <label>Camp Date</label>
        <input type="text" class="form-control" id="campDate"
               value="{{ ($campDuty->camp && $campDuty->camp->camp_date) ? \Carbon\Carbon::parse($campDuty->camp->camp_date)->format('d M Y') : ($campDuty->created_at ? $campDuty->created_at->format('d M Y') : '') }}"
               readonly>
    </div>
</div>


    <!-- Camp Duty Person Section -->
<div class="mb-4">
    <label><strong>Camp Duty Person</strong></label>
    <div id="dutyPersonContainer">
        @foreach($campDuty->persons as $index => $person)
        <div class="row mb-3 duty-person-row">
            <div class="form-group col-md-3">
                <label>First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control"
                       name="duty_first_name[]"
                       value="{{ old('duty_first_name.' . $index, $person->first_name ?? '') }}"
                       placeholder="Enter First Name"
                       required>
            </div>
            <div class="form-group col-md-3">
                <label>Middle Name</label>
                <input type="text" class="form-control"
                       name="duty_middle_name[]"
                       value="{{ old('duty_middle_name.' . $index, $person->middle_name ?? '') }}"
                       placeholder="Enter Middle Name">
            </div>
            <div class="form-group col-md-3">
                <label>Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control"
                       name="duty_last_name[]"
                       value="{{ old('duty_last_name.' . $index, $person->last_name ?? '') }}"
                       placeholder="Enter Last Name"
                       required>
            </div>
            <div class="form-group col-md-2">
                <label>Mobile No <span class="text-danger">*</span></label>
                <input type="tel" class="form-control"
                       name="duty_mobile[]"
                       value="{{ old('duty_mobile.' . $index, $person->mobile) }}"
                       placeholder="Enter 10-digit Mobile"
                       pattern="^\d{10}$"
                       maxlength="10"
                       required>
            </div>
           <div class="form-group col-md-1">
    <label style="visibility:hidden;">Remove</label>
    <button type="button" class="btn btn-dark remove-person" style="margin-top: 2px;">
        <i class="fa fa-times text-white"></i>
    </button>
</div>

        </div>
        @endforeach
    </div>

    <!-- Add More Button -->
    <button type="button" class="btn btn-success mt-2" onclick="addDutyPerson()">+ Add Another Person</button>
</div>


    <!-- Buttons -->
    <div class="row mt-3">
        <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('camp.duty.view', $company) }}" class="btn btn-dark">Back</a>
        </div>
    </div>
</form>

        </div>
      </div>
    </div>
  </div>

  <!-- ============================================================== -->

            
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
<!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>-->
<script>
function addDutyPerson() {
    const container = document.createElement('div');
    container.classList.add('row', 'mb-3', 'duty-person-row');
    container.innerHTML = `
        <div class="form-group col-md-3">
            <label>First Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="duty_first_name[]" placeholder="Enter First Name" required>
        </div>
        <div class="form-group col-md-3">
            <label>Middle Name</label>
            <input type="text" class="form-control" name="duty_middle_name[]" placeholder="Enter Middle Name">
        </div>
        <div class="form-group col-md-3">
            <label>Last Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="duty_last_name[]" placeholder="Enter Last Name" required>
        </div>
        <div class="form-group col-md-2">
            <label>Mobile No <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" name="duty_mobile[]" placeholder="Enter 10-digit Mobile Number" pattern="^\\d{10}$" maxlength="10" required>
        </div>
        <div class="form-group col-md-1">
    <label style="visibility:hidden;">Remove</label>
    <button type="button" class="btn btn-dark remove-person" style="margin-top: 2px;">
        <i class="fa fa-times text-white"></i>
    </button>
</div>

    `;
    document.getElementById("dutyPersonContainer").appendChild(container);
}

// Delegate remove event
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-person')) {
        e.target.closest('.duty-person-row').remove();
    }
});
</script>

           <x-footer />
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    let campSelect = document.getElementById('campSelect');
    let organiserInput = document.getElementById('organiserName');
    let campIdInput = document.getElementById('campId');
    let campDateInput = document.getElementById('campDate');

    function updateCampDetails() {
        let selectedOption = campSelect.options[campSelect.selectedIndex];
        if (!selectedOption) return;
        let organiser = selectedOption.getAttribute('data-organiser') || '';
        let campId = selectedOption.getAttribute('data-id') || '';
        let campDate = selectedOption.getAttribute('data-date') || '';

        if (organiser) organiserInput.value = organiser;
        if (campIdInput && campId) campIdInput.value = campId;
        if (campDateInput && campDate) campDateInput.value = campDate;
    }

    // Change event -> update organiser name, camp_id & camp date
    campSelect.addEventListener('change', updateCampDetails);

    // Pre-fill on page load (edit form & validation errors)
    if (campSelect.value) {
        updateCampDetails();
    }
});
</script>

</body>
