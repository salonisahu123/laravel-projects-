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
        <form method="POST" action="{{ route('camp.checklist.store', $company) }}">
    @csrf

   <!-- Camp, Blood Bank & Technician Selection -->
<div class="row mb-4">
    <div class="form-group col-md-4">
        <label>Camp Name <span class="text-danger">*</span></label>
        <select class="form-control" id="campSelect" name="camp_name" required>
            <option value="">-- Select Camp --</option>
            @foreach($camps as $camp)
                <option value="{{ $camp->camp_name }}" data-organiser="{{ $camp->organiser_name }}">
                    {{ $camp->camp_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group col-md-4">
        <label>Organiser Name <span class="text-danger">*</span></label>
        <input class="form-control" id="organiserName" name="organiser_name" value="" readonly>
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
                <tr>
                    <td>1</td>
                    <td style="text-align:left;">Sufficient area for conducting the Blood Donation Camp</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility1" name="facility[1]">
                            <label class="custom-control-label" for="facility1"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td style="text-align:left;">Continuous & Uninterrupted Electrical supply for equipment used in the Camp</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility2" name="facility[2]">
                            <label class="custom-control-label" for="facility2"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td style="text-align:left;">Adequate lighting for all the required activity</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility3" name="facility[3]">
                            <label class="custom-control-label" for="facility3"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td style="text-align:left;">Ventilation (Window / Fan / Airconditioned)</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility4" name="facility[4]">
                            <label class="custom-control-label" for="facility4"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td style="text-align:left;">Handwashing facility for Staff</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility5" name="facility[5]">
                            <label class="custom-control-label" for="facility5"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td style="text-align:left;">Reliable Communication system to the central office of the Controller / Camp Organiser</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility6" name="facility[6]">
                            <label class="custom-control-label" for="facility6"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>7</td>
                    <td style="text-align:left;">Furniture & Equipment arranged in the available space</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility7" name="facility[7]">
                            <label class="custom-control-label" for="facility7"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>8</td>
                    <td style="text-align:left;">Refreshment facility for Donor & Staff</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility8" name="facility[8]">
                            <label class="custom-control-label" for="facility8"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>9</td>
                    <td style="text-align:left;">Facilities for medical examination of the Donor</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility9" name="facility[9]">
                            <label class="custom-control-label" for="facility9"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>10</td>
                    <td style="text-align:left;">Toilet Facility</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility10" name="facility[10]">
                            <label class="custom-control-label" for="facility10"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>11</td>
                    <td style="text-align:left;">Cleanliness</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility11" name="facility[11]">
                            <label class="custom-control-label" for="facility11"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>12</td>
                    <td style="text-align:left;">Proper disposal of waste : Dustbins</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility12" name="facility[12]">
                            <label class="custom-control-label" for="facility12"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>13</td>
                    <td style="text-align:left;">Total No of Beds</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility13" name="facility[13]">
                            <label class="custom-control-label" for="facility13"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>14</td>
                    <td style="text-align:left;">Total No. of Donor Expected</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility14" name="facility[14]">
                            <label class="custom-control-label" for="facility14"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>15</td>
                    <td style="text-align:left;">No. of Doctors & Hospitals available Near Location & Phone No</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility15" name="facility[15]">
                            <label class="custom-control-label" for="facility15"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>16</td>
                    <td style="text-align:left;">Voluntary Blood Donation Camp Occasion</td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="facility16" name="facility[16]">
                            <label class="custom-control-label" for="facility16"></label>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Buttons -->
    <div class="row mt-3">
        <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="button" class="btn btn-info" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
            <a href="{{route('camp.checklist.view', ['company' => $company])}}"><button type="button" class="btn btn-dark">Back</button></a>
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
document.getElementById('campSelect').addEventListener('change', function () {
    let organiser = this.options[this.selectedIndex].getAttribute('data-organiser') || '';
    document.getElementById('organiserName').value = organiser;
});
</script>

</body>
