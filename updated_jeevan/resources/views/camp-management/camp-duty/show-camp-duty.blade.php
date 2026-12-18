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
            <!-- Camp Info -->
         <h3 class="card-title mb-4 fw-bold">Camp Duty</h3>


           <div class="row ">
    <div class="form-group col-md-4">
        <label><strong>Camp Name</strong></label>
        <input type="text" class="form-control" value="{{ $campDuty->camp_name }}" disabled>
    </div>

    <div class="form-group col-md-4">
        <label><strong>Organiser Name</strong></label>
        <input type="text" class="form-control" value="{{ $campDuty->organiser_name }}" disabled>
    </div>

    <div class="form-group col-md-4">
        <label><strong>Camp Date</strong></label>
        <input type="text" class="form-control" value="{{ ($campDuty->camp && $campDuty->camp->camp_date) ? \Carbon\Carbon::parse($campDuty->camp->camp_date)->format('d M Y') : ($campDuty->created_at ? $campDuty->created_at->format('d M Y') : 'N/A') }}" disabled>
    </div>
</div>


            <!-- Camp Duty Persons -->
            <h5 class="mt-4">Duty Persons</h5>
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>SN</th>
                        <th>Person Name</th>
                        <th>Mobile</th>
                     
                    </tr>
                </thead>
                <tbody>
                    @foreach($campDuty->persons as $index => $person)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $person->first_name }} {{ $person->middle_name }} {{ $person->last_name }}</td>
                        <td>{{ $person->mobile }}</td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Back Button -->
            <div class="text-right mt-3">
                <a href="{{ route('camp.duty.view', $company) }}" class="btn btn-dark">Back</a>
            </div>
        </div>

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

</body>
