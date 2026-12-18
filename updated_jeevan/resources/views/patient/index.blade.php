<style>
    .fa{
       color: #fff;
    }

</style>
   @php
   use App\Helpers\PermissionHelper;
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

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
                <h3 class="card-title" style="font-weight:600 !important;     font-size: 1.2rem !important;">Patient Registration</h3>
              @if(
    PermissionHelper::check('patient_add') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
    <a href="{{route('patient.create', ['company' => $company])}}" class="btn btn-danger">
        + Add Patient
    </a>
@endif

            </div>

            <div class="table-responsive">
                <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Patient Name</th>
               <th>Age/Gender</th>
               <th>Patient ID</th>
            <th>Request Type</th>
            
            <!--<th>Gender</th>-->
         
            <th>Date & Time</th>
             @if(
    PermissionHelper::check('patient_print') ||  PermissionHelper::check('patient_edit') ||    PermissionHelper::check('patient_delete') ||
    strtolower(Auth::user()->is_admin) === 'admin' ||
    strtolower(Auth::user()->role_id) === 'admin'
)
            <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($patients as $key => $patient)
        <tr class="odd">
            <td>{{++$key}}</td>
          
           <td style="text-align:left">
                <a href="{{ route('patient.show', ['company' => $company, 'patient' => $patient->id]) }}">
                {{ $patient->prefix }} {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->surname }}
                  </a>
                </td>
                <td>
                @if($patient->age && $patient->age_unit)
               {{ $patient->age }} {{ strtoupper(substr($patient->age_unit, 0, 1)) }}/{{ strtoupper(substr($patient->gender, 0, 1)) }}


                @else
                    N/A
                @endif
            </td>
            <td>{{ $patient->unique_no }}</td>
            <td>{{ Str::ucfirst(Str::lower($patient->request_type)) }}</td>

            
            <!--<td>{{ $patient->gender }}</td>-->
          
             <td>{{ $patient->created_at }}</td>
              @if(
    PermissionHelper::check('patient_print') ||  PermissionHelper::check('patient_edit') ||    PermissionHelper::check('patient_delete') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
            <td>
                
                <!-- Edit Button -->
     @if(
    PermissionHelper::check('patient_print') ||
    strtolower(Auth::user()->is_admin) === 'admin' ||
    strtolower(Auth::user()->role_id) === 'admin'
)
    <a href="{{ route('patientPrint', ['company' => $company, 'id' => $patient->id]) }}" 
       target="_blank" 
       class="btn btn-sm btn-success"
       data-toggle="tooltip"
       title="Print Record">
        <i class="fa fa-print"></i>
    </a>
    
    <!-- Print Barcode Button -->
    <a href="{{ route('patient.barcode', ['company' => $company, 'id' => $patient->id]) }}" 
       target="_blank" 
       class="btn btn-sm btn-info"
       data-toggle="tooltip"
       title="Print Barcodes">
        <i class="fa fa-barcode"></i>
    </a>
@endif


           
                <!-- Edit Button -->
              @if(
    PermissionHelper::check('patient_edit') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
    <a href="{{ route('patient.edit', ['company' => $company, 'patient' => $patient->id]) }}">
        <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
            <i class="fa fa-edit"></i>
        </button>
    </a>
@endif


                <!-- Delete Form -->
                @if(
    PermissionHelper::check('patient_delete') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
<form action="{{ route('patient.destroy', ['company' => $company, 'patient' => $patient->id]) }}" 
      method="POST" 
      style="display:inline-block;"
      onsubmit="return confirm('Are you sure you want to delete this record?');">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger btn-sm" data-toggle="tooltip" title="Delete Record">
        <i class="fa fa-trash"></i>
    </button>
</form>
@endif

@if($patient->journey_status !== 'completed')
<button type="button" class="btn btn-warning btn-sm text-white" 
        data-toggle="tooltip" title="Refund / Complete Journey"
        onclick="openRefundModal({{ $patient->id }}, {{ $patient->total_amount }}, '{{ $patient->journey_status }}', {{ htmlspecialchars(json_encode($patient->refunds)) }})">
    <i class="fa fa-undo"></i>
</button>
@endif

            </td>
            @endif
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No patients found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

            </div>
        </div>
    </div>
</div>

                </div>
           <!-- Refund Modal -->
<div class="modal fade" id="refundModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Refund & Complete Journey</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="refundForm" method="POST" action="">
          @csrf
          <div class="modal-body">
              <div class="form-group">
                  <label>Total Collected Amount</label>
                  <input type="text" class="form-control" id="refundTotalAmount" readonly>
              </div>
              <div class="form-group">
                  <label>Previously Refunded</label>
                  <input type="text" class="form-control" id="refundPreviousAmount" readonly>
              </div>
              <div class="form-group">
                  <label>Refund Amount (Leave 0 if only completing journey)</label>
                  <input type="number" class="form-control" name="refund_amount" id="refundAmountInput" step="0.01" min="0" value="0" required>
              </div>
              <div class="form-group">
                  <label>Remark (Required for refund)</label>
                  <textarea class="form-control" name="remark" id="refundRemark"></textarea>
              </div>
              <div class="form-group form-check">
                  <input type="checkbox" class="form-check-input" name="mark_completed" id="markCompletedCheck" value="1">
                  <label class="form-check-label" for="markCompletedCheck">Mark Journey as Completed</label>
              </div>
              
              <div class="mt-3">
                  <h6>Refund History:</h6>
                  <ul id="refundHistoryList" class="list-group list-group-flush text-muted" style="font-size: 13px;">
                  </ul>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="refundSubmitBtn">Process Refund</button>
          </div>
      </form>
    </div>
  </div>
</div>

           <!-- Print Modal -->
<div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Print Receipt</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body" style="padding:0; height: 80vh;">
          
          <iframe id="printIframe"
                  src=""   <!-- EMPTY -->
                  style="width:100%; height:100%; border:none;">
          </iframe>

      </div>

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
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success') && session('new_patient_id'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    }).then((result) => {
        if (result.isConfirmed) {

            // Open modal
            // $('#printModal').modal('show');

            // Set iframe source only after OK clicked
            let iframe = document.getElementById("printIframe");
            iframe.src = "{{ route('patientPrint', ['company' => $company, 'id' => session('new_patient_id')]) }}";

            iframe.onload = function () {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();

                iframe.contentWindow.onafterprint = function () {
                    $('#printModal').modal('hide');
                };
            };
        }
    });
</script>
@endif


<script>
    function openRefundModal(patientId, totalAmount, journeyStatus, refunds) {
        let totalRefunded = 0;
        let historyHtml = '';
        
        if(refunds && refunds.length > 0) {
            refunds.forEach(r => {
                totalRefunded += parseFloat(r.refund_amount);
                let dateStr = new Date(r.created_at).toLocaleString();
                historyHtml += `<li class="list-group-item py-1 px-0">Rs. ${parseFloat(r.refund_amount).toFixed(2)} on ${dateStr} - ${r.remark || 'No remark'}</li>`;
            });
        }
        
        if(historyHtml === '') {
            historyHtml = '<li class="list-group-item py-1 px-0">No past refunds.</li>';
        }
        
        document.getElementById('refundTotalAmount').value = parseFloat(totalAmount).toFixed(2);
        document.getElementById('refundPreviousAmount').value = totalRefunded.toFixed(2);
        document.getElementById('refundHistoryList').innerHTML = historyHtml;
        
        document.getElementById('refundAmountInput').max = (parseFloat(totalAmount) - totalRefunded).toFixed(2);
        document.getElementById('refundAmountInput').value = 0;
        document.getElementById('refundRemark').value = '';
        
        let completedCheck = document.getElementById('markCompletedCheck');
        let submitBtn = document.getElementById('refundSubmitBtn');
        
        if(journeyStatus === 'completed') {
            completedCheck.checked = true;
            completedCheck.disabled = true;
            if(totalRefunded >= parseFloat(totalAmount)) {
                submitBtn.disabled = true;
            } else {
                submitBtn.disabled = false;
            }
        } else {
            completedCheck.checked = false;
            completedCheck.disabled = false;
            submitBtn.disabled = false;
        }
        
        // Ensure action URL has proper company param by replacing placeholder
        let company = '{{ request()->route("company") ?? "default" }}';
        let actionUrl = `/${company}/patient/refund/${patientId}`;
        document.getElementById('refundForm').action = actionUrl;
        
        $('#refundModal').modal('show');
    }
</script>

</body>
