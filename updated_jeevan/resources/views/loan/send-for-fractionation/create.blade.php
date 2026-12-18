<style>
  .hidden {
    display: none;
  }
</style>
<body>
  @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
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
        <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Send for Fractionation</h3>
        <div class="col-12">
            <form id="sendBagsForm" method="POST" action="{{ route('allocateForFractionation.sendBags', ['company' => $company]) }}">
                @csrf
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Bag ID</th>
                            <th>Component</th>
                            <th>Outward For</th>
                            <th>Send</th>
                        </tr>
                    </thead>
                    <tbody id="bagsList">
                        @foreach($loanOutwards as $loan)
                            @foreach($loan->bags as $bag)
                            <tr>
                                <td>{{ $bag->bag_id }}</td>
                                <td>{{ $bag->component }}</td>
                                <td>{{ $loan->loan_bank_name }}</td>
                                <td>
                                    <input type="checkbox" name="bags_to_send[]" value="{{ $bag->id }}" />
                                </td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>

                <div class="row mt-3">
                    <div class="col-md-12 text-right">
                        <button type="submit" class="btn btn-primary">Send Selected Bags</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('sendBagsForm').addEventListener('submit', function(e){
    const checked = document.querySelectorAll('input[name="bags_to_send[]"]:checked');
    if(checked.length === 0){
        e.preventDefault();
        alert('Please select at least one bag to send.');
    }
});
</script>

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
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->

</body>
