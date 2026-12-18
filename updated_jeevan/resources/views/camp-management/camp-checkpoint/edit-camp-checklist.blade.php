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
                <h4 class="card-title">Camp Checkpoint</h4>

                <form method="POST" 
                      action="{{ isset($checklist) ? route('camps.checklist.update', [$company, $checklist->id]) : route('camp.checklist.store', $company) }}">
                    @csrf
                    @if(isset($checklist))
                        @method('PUT')
                    @endif

                    <!-- Camp, Blood Bank & Technician Selection -->
                   <div class="row mb-4">
                        <div class="form-group col-md-4">
                            <label>Camp Name <span class="text-danger">*</span></label>
                            <select class="form-control" id="campSelect" name="camp_name" required>
                                <option value="">-- Select Camp --</option>
                                @foreach($camps as $camp)
                                    <option value="{{ $camp->camp_name }}" 
                                            data-organiser="{{ $camp->organiser_name }}"
                                            {{ isset($checklist) && $checklist->camp_name == $camp->camp_name ? 'selected' : '' }}>
                                        {{ $camp->camp_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    
                        <div class="form-group col-md-4">
                            <label>Organiser Name <span class="text-danger">*</span></label>
                            <input class="form-control" id="organiserName" name="organiser_name" 
                                   value="{{ $checklist->organiser_name ?? '' }}" readonly>
                        </div>
                    </div>


                    <!-- Facilities Table -->
                    <h5 class="mt-3 text-primary">Pre Camp Site Inspection Report</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">S.No</th>
                                    <th style="width: 65%;">Required Facility</th>
                                    <th style="width: 30%;">Available</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $facilities = [
                                        1 => 'Sufficient area for conducting the Blood Donation Camp',
                                        2 => 'Continuous & Uninterrupted Electrical supply for equipment used in the Camp',
                                        3 => 'Adequate lighting for all the required activity',
                                        4 => 'Ventilation (Window / Fan / Airconditioned)',
                                        5 => 'Handwashing facility for Staff',
                                        6 => 'Reliable Communication system to the central office of the Controller / Camp Organiser',
                                        7 => 'Furniture & Equipment arranged in the available space',
                                        8 => 'Refreshment facility for Donor & Staff',
                                        9 => 'Facilities for medical examination of the Donor',
                                        10 => 'Toilet Facility',
                                        11 => 'Cleanliness',
                                        12 => 'Proper disposal of waste : Dustbins',
                                        13 => 'Total No of Beds',
                                        14 => 'Total No. of Donor Expected',
                                        15 => 'No. of Doctors & Hospitals available Near Location & Phone No',
                                        16 => 'Voluntary Blood Donation Camp Occasion',
                                    ];
                                @endphp

                                @foreach($facilities as $key => $label)
                                    <tr>
                                        <td>{{ $key }}</td>
                                        <td style="text-align:left;">{{ $label }}</td>
                                        <td>
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" 
                                                       id="facility{{ $key }}" 
                                                       name="facility[{{ $key }}]" 
                                                       {{ isset($checklist) && $checklist->{'facility_'.$key} ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="facility{{ $key }}"></label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Buttons -->
                    <div class="row mt-3">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($checklist) ? 'Update' : 'Submit' }}
                            </button>
                            <button type="button" class="btn btn-info" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                            <button type="button" class="btn btn-dark" onclick="window.history.back()">Back</button>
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

    // On change
    campSelect.addEventListener('change', function () {
        let organiser = this.options[this.selectedIndex].getAttribute('data-organiser') || '';
        organiserInput.value = organiser;
    });

    // On page load (to set organiser for already selected camp in edit mode)
    if (campSelect.value) {
        let selectedOption = campSelect.options[campSelect.selectedIndex];
        organiserInput.value = selectedOption.getAttribute('data-organiser') || '';
    }
});
</script>

</body>
