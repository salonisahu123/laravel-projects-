<style>
  .hidden {
    display: none;
  }
.table thead th {
    vertical-align: bottom;
    border-bottom: 2px solid #e8eef3;
    text-align: center !important;
    font-weight: 700 !important;
}
.table th, .table thead th, b, html body .font-weight-medium, strong {
    font-weight: 700 !important;
}
  /* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 40px !important;   /* adjust as needed */
    display: flex;
    align-items: center;       /* vertically center text */
    font-size: 16px;  
        color: black; /* increase font size */
}
.select2-results__option {
    padding: 6px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}

/* Adjust the rendered text */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px !important; /* slightly less than height */
}

/* Adjust the arrow position */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important; 
    color: white !important;
}
.select2-container--default .select2-selection--multiple {
    min-height: 44px;   /* default is ~36px */
    padding: 4px;       /* extra padding for space */
    line-height: 16px;
}
.select2-container .select2-search--inline .select2-search__field {
    box-sizing: border-box;
    border: none;
    font-size: 100%;
    margin-top: 5px !important;
    margin-left: 5px;
    padding: 5px !important;
    max-width: 100%;
    resize: none;
    height: 26px !important;
    vertical-align: bottom;
    font-family: sans-serif;
    overflow: hidden;
    word-break: keep-all;
}
.select2-container--default .select2-selection__clear {
    display: none;
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                <!-- basic table -->
               <div class="row">
                 <div class="col-12">
  <div class="card">
    <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="card-title">Edit Patient Disease Registration</h4>

    </div>

<form id="patientForm" action="{{ route('patient-disease-registrations.update', [$company, $patient->id]) }}" method="POST">
  @csrf
  @method('PUT') <!-- Important for update -->


  <div class="row">
    <!-- First Name -->
    <div class="form-group col-md-4">
      <label>First Name <span class="text-danger">*</span></label>
      <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $patient->first_name) }}" placeholder="Enter First Name">
      @error('first_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    <!-- Middle Name -->
    <div class="form-group col-md-4">
      <label>Middle Name</label>
      <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $patient->middle_name) }}" placeholder="Enter Middle Name">
      @error('middle_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    <!-- Last Name -->
    <div class="form-group col-md-4">
      <label>Last Name</label>
      <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $patient->last_name) }}" placeholder="Enter Last Name">
      @error('last_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
  </div>

  <div class="row">
    <!-- Hospital Name -->
    <div class="form-group col-md-4">
      <label>Hospital <span class="text-danger">*</span></label>
      <div class="input-group">
        <select class="form-control hospital-select" name="hospital_name" id="hospitalSelect">
            <option value="">-- Select Hospital --</option>
            @foreach($hospitals as $hospital)
                <option value="{{ $hospital->name }}" {{ old('hospital_name', $patient->hospital_name) == $hospital->name ? 'selected' : '' }}>
                    {{ $hospital->name }}
                </option>
            @endforeach
        </select>
        <div class="input-group-append">
          <button type="button" class="btn btn-danger" onclick="openHospitalModal()">   <i class="fa fa-plus text-white"></i></button>
        </div>
      </div>
      @error('hospital_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
      <div class="form-group col-md-4">
    <label>Disease Name <span class="text-danger">*</span></label>
    <select name="disease_name" class="form-control">
      <option value="">-- Select Disease --</option>
      <option value="THALESEMIA" {{ old('disease_name', $patient->disease_name) == 'THALESEMIA' ? 'selected' : '' }}>Thalesemia</option>
      <option value="SICKEL_CELL" {{ old('disease_name', $patient->disease_name) == 'SICKEL_CELL' ? 'selected' : '' }}>Sickel Cell</option>
      <option value="HAEMOPHILIA" {{ old('disease_name', $patient->disease_name) == 'HAEMOPHILIA' ? 'selected' : '' }}>Haemophilia</option>
    </select>
    @error('disease_name')
      <small class="text-danger">{{ $message }}</small>
    @enderror
  </div>
                    <div class="form-group col-md-4">
                                        <label>Age<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" name="age" class="form-control" value="{{ old('age', $patient->age) }}">
                                            <select class="form-control" name="age_unit" style="max-width: 120px;">
                                                @foreach(['day','month','year'] as $unit)
                                                    <option value="{{ $unit }}" {{ old('age_unit', $patient->age_unit) == $unit ? 'selected' : '' }}>{{ ucfirst($unit) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('age')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @error('age_unit')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>  
    <!-- Mobile -->
   <div class="form-group col-md-4">
    <label>Mobile <span class="text-danger">*</span></label>
    <input type="tel"
           name="mobile"
           class="form-control only-10-digit"
           value="{{ old('mobile', $patient->mobile) }}"
           placeholder="Enter Mobile Number">
    @error('mobile')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

    <!-- Date -->
    <div class="form-group col-md-4">
      <label>Date</label>
      <input type="datetime-local" 
       name="date" 
       class="form-control" 
       value="{{ old('date', $patient->date ?? \Carbon\Carbon::now('Asia/Kolkata')->format('Y-m-d\TH:i')) }}" readonly>

      @error('date')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
  </div>

  <h4>Guardian Details</h4> 

  <div class="row">
    <!-- Relative Details -->
 
    <!-- Relative Name -->
    <div class="form-group col-md-4">
      <label>First Name</label>
      <input type="text" name="guardian_first_name" class="form-control" value="{{ old('guardian_first_name', $patient->guardian_first_name) }}" placeholder="Enter First Name">
      @error('guardian_first_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
     <div class="form-group col-md-4">
      <label>Middle Name</label>
      <input type="text" name="guardian_middle_name" class="form-control" value="{{ old('guardian_middle_name', $patient->guardian_middle_name) }}" placeholder="Enter Middle Name">
      @error('guardian_middle_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
     <div class="form-group col-md-4">
      <label>Last Name</label>
      <input type="text" name="guardian_last_name" class="form-control" value="{{ old('guardian_last_name', $patient->guardian_last_name) }}" placeholder="Enter Last Name">
      @error('guardian_last_name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
    <div class="form-group col-md-4">
    <label>Mobile No</label>
    <input type="tel"
           name="guardian_mobile_no"
           class="form-control only-10-digit"
           value="{{ old('guardian_mobile_no', $patient->guardian_mobile_no) }}"
           placeholder="Enter Mobile No">
    @error('guardian_mobile_no')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
       <div class="form-group col-md-4">
      <label>Address</label>
      <input type="text" name="address" class="form-control" value="{{ old('address', $patient->address) }}" placeholder="Enter Address">
      @error('address')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>
  </div>


  <!-- Buttons -->
  <div class="row mt-4">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('patient-disease-registrations.index', $company) }}" class="btn btn-dark">Back</a>
    </div>
  </div>
</form>
</div>

<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Hospital</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
            <label for="newHospitalName">Hospital Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="newHospitalName" placeholder="Enter Hospital Name">
        </div>
        <div class="form-group">
    <label for="newHospitalMobileNo">
        Hospital Mobile No <span class="text-danger">*</span>
    </label>
    <input 
        type="tel" 
        class="form-control" 
        id="newHospitalMobileNo"
        placeholder="Enter Hospital Mobile No"
    >
</div>

        <div class="form-group">
            <label for="newHospitalAddress">Hospital Address <span class="text-danger">*</span></label>
            <textarea class="form-control" id="newHospitalAddress" placeholder="Enter Hospital Address"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="saveHospitalBtn">Save</button>
      </div>

    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.only-10-digit').forEach(function (input) {

        input.addEventListener('input', function () {
            // allow only numbers
            this.value = this.value.replace(/\D/g, '');

            // limit to 10 digits
            if (this.value.length > 10) {
                this.value = this.value.substring(0, 10);
            }
        });

    });
});
</script>
<script>
document.getElementById('newHospitalMobileNo').addEventListener('input', function () {
    // Remove non-numeric characters
    this.value = this.value.replace(/[^0-9]/g, '');

    // Limit to 10 digits
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
});
</script>

<script>
$(document).ready(function() {
    $('#hospitalSelect').select2({
        placeholder: "-- Select Hospital --",
        allowClear: true
    });

    function openHospitalModal() {
        $('#addHospitalModal').modal('show');
    }

    $('#saveHospitalBtn').click(function() {
        let name = $('#newHospitalName').val().trim();
        let mobile = $('#newHospitalMobileNo').val().trim();
        let address = $('#newHospitalAddress').val().trim();

        if (!name || !mobile || !address) {
            alert('Please fill all hospital details.');
            return;
        }

        $.ajax({
            url: "/{{ $company }}/hospitals",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                name: name,
                mobile: mobile,
                address: address
            },
            success: function(response) {
                if (response.success) {
                    $('#hospitalSelect').append(
                        `<option value="${response.hospital.name}" selected>${response.hospital.name}</option>`
                    ).trigger('change');

                    $('#addHospitalModal').modal('hide');
                    $('#newHospitalName').val('');
                    $('#newHospitalMobileNo').val('');
                    $('#newHospitalAddress').val('');
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON.errors.name[0]);
            }
        });
    });

    window.openHospitalModal = openHospitalModal; // make accessible globally
});
</script>

  </div>
</div>

                </div>
                <!-- ============================================================== -->
            </div>
            

            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
           <x-footer />
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    
    
<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Hospital</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
    <div class="form-group">
        <label for="newHospitalName">Hospital Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="newHospitalName" placeholder="Enter Hospital Name">
    </div>

    <div class="form-group">
        <label for="newHospitalMobileNo">Hospital Mobile No <span class="text-danger">*</span></label>
        <input type="tel" class="form-control" id="newHospitalMobileNo" placeholder="Enter Hospital Mobile No">
    </div>

    <div class="form-group">
        <label for="newHospitalAddress">Hospital Address <span class="text-danger">*</span></label>
        <textarea class="form-control" id="newHospitalAddress" placeholder="Enter Hospital Address"></textarea>
    </div>
</div>


      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="saveHospitalBtn">Save</button>
      </div>

    </div>
  </div>
</div>

    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#hospitalSelect').select2({
        placeholder: "-- Select Hospital --",
        allowClear: true
    });

    function openHospitalModal() {
        $('#addHospitalModal').modal('show');
    }

    $('#saveHospitalBtn').click(function() {
        let name = $('#newHospitalName').val().trim();
        let mobile = $('#newHospitalMobileNo').val().trim();
        let address = $('#newHospitalAddress').val().trim();

        if (!name || !mobile || !address) {
            alert('Please fill all hospital details.');
            return;
        }

        $.ajax({
            url: "/{{ $company }}/hospitals",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                name: name,
                mobile: mobile,
                address: address
            },
            success: function(response) {
                if (response.success) {
                    $('#hospitalSelect').append(
                        `<option value="${response.hospital.name}" selected>${response.hospital.name}</option>`
                    ).trigger('change');

                    $('#addHospitalModal').modal('hide');
                    $('#newHospitalName').val('');
                    $('#newHospitalMobileNo').val('');
                    $('#newHospitalAddress').val('');
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON.errors.name[0]);
            }
        });
    });

    window.openHospitalModal = openHospitalModal; // make accessible globally
});
</script>

</body>
