<style>
    .fa{
       color: #fff;
    }
    .admin-permanent-delete-btn .fa,
    .admin-permanent-delete-btn i {
       color: #ff4d4f !important;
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
                <h3 class="card-title">Donor Registration</h3>
                @if(PermissionHelper::check('donor_add') || strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin')
    
    <div class="d-flex align-items-center">


        <a href="{{ route('donor.create', ['company' => $company]) }}" class="btn btn-danger" style="margin-right: 5px;">
            + Add Donor
        </a>

        <a href="{{ route('donor.import.index', ['company' => $company]) }}" class="btn btn-danger">
            + Import
        </a>
    </div>  
@endif

   </div>

            <div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
             <th>Donor Name</th>
             <th>Age/Gender</th>
            <th>Donor ID</th>
            <th>Donor Type</th>
            <th>Mobile Number</th>
            <th>Signature</th>
            <th>Date & Time</th>
                @if(PermissionHelper::check('donor_print') || PermissionHelper::check('donor_edit') ||PermissionHelper::check('donor_delete') || strtolower(Auth::user()->is_admin)==='admin'|| strtolower(Auth::user()->role_id) === 'admin')
            <th>Action</th>
            @endif
        </tr>
    </thead>
    @php
        $isAdminUser = (strtolower(Auth::user()->is_admin ?? '') === 'admin' || strtolower(Auth::user()->role_id ?? '') === 'admin');
    @endphp
    <tbody>
        @foreach($donors as $key => $donor)
        <tr class="odd">
            <td>{{++$key}}</td>
              <td style="text-align:left">
                   @if($donor->step === 'completed')
                       <a href="{{ route('donor.show', ['company' => $company, 'id' => $donor->id]) }}"> 
                           {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
                       </a>
                   @elseif($donor->step === 'camp_stub')
                       <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}">
                           <span class="badge bg-warning text-dark">Pending Camp Details</span>
                       </a>
                   @else
                       <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}" class="text-primary font-weight-bold"> 
                           {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
                       </a>
                   @endif
                </td>
                   <td>
            {{ $donor->age }} Y/{{ strtoupper(substr($donor->gender, 0, 1)) }}
            </td>
            <td style="text-align:left">
                @if($donor->step === 'completed' && !empty($donor->unique_number))
                    <strong>{{$donor->unique_number}}</strong>
                @elseif($donor->step === 'step1_done')
                    <span class="badge bg-warning text-dark"><i class="fa fa-clock"></i> Draft (Step 1 Done)</span>
                @elseif($donor->step === 'step2_done')
                    <span class="badge bg-info text-dark"><i class="fa fa-clock"></i> Draft (Step 2 Done)</span>
                @elseif($donor->step === 'camp_stub')
                    <span class="badge bg-secondary">Pending Camp Details</span>
                @else
                    <span class="badge bg-secondary">Incomplete</span>
                @endif
            </td>
          
         <td>{{ ucfirst(strtolower($donor->donor_type)) }}</td>

            <td>{{ $donor->mobile }}</td>

            <td style="text-align:center;" class="donor-sig-status-{{ $donor->id }}">
                @if($donor->step === 'completed')
                    @if(!empty($donor->signature))
                        <button type="button" 
                                class="btn btn-sm btn-success open-signature-pad" 
                                data-donor-id="{{ $donor->id }}" 
                                data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                                data-donor-uid="{{ $donor->unique_number }}"
                                data-signature-url="{{ asset($donor->signature) }}"
                                title="Signature Saved. Click to View or Re-sign">
                            <i class="fa fa-check"></i> Signed
                        </button>
                    @else
                        <button type="button" 
                                class="btn btn-sm btn-warning text-white open-signature-pad" 
                                data-donor-id="{{ $donor->id }}" 
                                data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                                data-donor-uid="{{ $donor->unique_number }}"
                                data-signature-url=""
                                title="Click to Add Signature (Optional)">
                            <i class="fa fa-pen"></i> Sign
                        </button>
                    @endif
                @else
                    <span class="badge bg-secondary">Incomplete</span>
                @endif
            </td>
         
            <td>{{ $donor->created_at }}</td>
                      @if(PermissionHelper::check('donor_print') || PermissionHelper::check('donor_edit') ||PermissionHelper::check('donor_delete') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
   
           <td>

    @if($donor->step !== 'completed')
        {{-- INCOMPLETE / DRAFT DONOR: Allow resuming or deleting --}}
        @if(PermissionHelper::check('donor_edit') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
            <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}" 
               class="btn btn-sm btn-primary" 
               data-toggle="tooltip" 
               title="Complete Registration">
                <i class="fa fa-edit"></i> Complete
            </a>
        @endif

        @if($isAdminUser)
            <button type="button" 
                    class="btn btn-sm btn-dark text-white admin-permanent-delete-btn" 
                    data-donor-id="{{ $donor->id }}"
                    data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                    data-donor-uid="{{ $donor->unique_number }}"
                    data-check-url="{{ route('donor.checkDeleteStatus', ['company' => $company, 'id' => $donor->id]) }}"
                    data-delete-url="{{ route('donor.forceDestroy', ['company' => $company, 'id' => $donor->id]) }}"
                    data-toggle="tooltip" 
                    title="Permanent Delete Draft (Admin Only)">
                <i class="fa fa-trash-alt text-danger"></i>
            </button>
        @elseif(PermissionHelper::check('donor_delete'))
            <form action="{{ route('donor.destroy', ['company' => $company, 'id' => $donor->id]) }}" 
                  method="POST"
                  class="delete-form"
                  style="display:inline-block;"
                  onsubmit="return confirm('Are you sure you want to discard this incomplete registration draft?');">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Discard Draft">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
        @endif
    @else
        {{-- COMPLETED DONOR: Full Actions --}}
        {{-- PRINT --}}
        @if(PermissionHelper::check('donor_print') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
            <a href="{{ route('donorPrint', ['company' => $company, 'id' => $donor->id]) }}" 
               target="_blank" 
               class="btn btn-sm btn-success"
               data-toggle="tooltip"
               title="Print Record">
                <i class="fa fa-print"></i>
            </a>
            
            <!-- Print Barcode -->
            <a href="{{ route('donor.barcode', ['company' => $company, 'id' => $donor->id]) }}" 
               target="_blank" 
               class="btn btn-sm btn-info"
               data-toggle="tooltip"
               title="Print Barcodes">
                <i class="fa fa-barcode"></i>
            </a>

            <!-- Signature Option -->
            <button type="button" 
                    class="btn btn-sm {{ !empty($donor->signature) ? 'btn-success' : 'btn-warning text-white' }} open-signature-pad donor-sig-btn-{{ $donor->id }}" 
                    data-donor-id="{{ $donor->id }}" 
                    data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                    data-donor-uid="{{ $donor->unique_number }}"
                    data-signature-url="{{ !empty($donor->signature) ? asset($donor->signature) : '' }}"
                    data-toggle="tooltip" 
                    title="{{ !empty($donor->signature) ? 'View / Re-sign Signature' : 'Add Signature (Optional)' }}">
                <i class="fa fa-pen"></i>
            </button>
        @endif

        {{-- EDIT --}}
        @if(PermissionHelper::check('donor_edit') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
            <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}">
                <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
                    <i class="fa fa-edit"></i>
                </button>
            </a>
        @endif

        {{-- DELETE --}}
        @if($isAdminUser)
            {{-- PERMANENT DELETE (ADMIN ONLY with Pre-Check & Full Warning) --}}
            <button type="button" 
                    class="btn btn-sm btn-dark text-white admin-permanent-delete-btn" 
                    data-donor-id="{{ $donor->id }}"
                    data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                    data-donor-uid="{{ $donor->unique_number }}"
                    data-check-url="{{ route('donor.checkDeleteStatus', ['company' => $company, 'id' => $donor->id]) }}"
                    data-delete-url="{{ route('donor.forceDestroy', ['company' => $company, 'id' => $donor->id]) }}"
                    data-toggle="tooltip" 
                    title="Permanent Delete (Admin Only)">
                <i class="fa fa-trash-alt text-danger"></i>
            </button>
        @elseif(PermissionHelper::check('donor_delete'))
            <form action="{{ route('donor.destroy', ['company' => $company, 'id' => $donor->id]) }}" 
                  method="POST"
                  class="delete-form"
                  style="display:inline-block;"
                  onsubmit="return confirm('Are you sure you want to mark this donor as inactive?');">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Mark Inactive">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
        @endif
    @endif

</td>
@endif
        </tr>
        @endforeach
    </tbody>
</table>



            </div>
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

    <!-- Hidden Form for Permanent Delete -->
    <form id="adminPermanentDeleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    @include('donor.signatureModal')
</body>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}",
        confirmButtonColor: '#d33',
    });
</script>
@endif

<script>
    // Select all standard delete forms (for staff/marking inactive)
    document.querySelectorAll('.delete-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to mark this donor as inactive?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Admin Permanent Delete with Pre-check & Comprehensive Warning
    document.querySelectorAll('.admin-permanent-delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const checkUrl = this.getAttribute('data-check-url');
            const deleteUrl = this.getAttribute('data-delete-url');
            const donorName = this.getAttribute('data-donor-name') || 'Donor';
            const donorUid = this.getAttribute('data-donor-uid') || '';

            // Step 1: Loading alert
            Swal.fire({
                title: 'Checking Donor Status...',
                html: 'Analyzing donor journey, components, stocks, and patient allocation status...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Step 2: Fetch Pre-check status from server
            fetch(checkUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Check Failed',
                        text: data.message || 'Unable to check donor status.'
                    });
                    return;
                }

                const stages = data.stages;
                const d = data.donor;

                // Condition A: If bag/component has been ISSUED to a patient -> STRICT BLOCK
                if (stages.is_issued) {
                    const bagNums = stages.issued_bag_numbers.length > 0 
                        ? `<p class="mb-1 text-danger font-weight-bold">Issued Bag Barcode / No: ${stages.issued_bag_numbers.join(', ')}</p>` 
                        : '';

                    Swal.fire({
                        icon: 'error',
                        title: '<span style="color:#d33;">Permanent Deletion Prohibited!</span>',
                        html: `
                            <div class="text-left p-2" style="font-size: 13.5px; line-height: 1.6;">
                                <div class="alert alert-danger mb-3">
                                    <strong><i class="fa fa-ban"></i> Action Blocked:</strong><br>
                                    This donor's blood bag or component has already been <b>ISSUED to a patient</b> (${stages.issued_count} issue record(s)).
                                </div>
                                <div class="bg-light p-2 rounded mb-2 border">
                                    <p class="mb-1"><strong>Donor:</strong> ${d.name} (${d.unique_number})</p>
                                    <p class="mb-1"><strong>Blood Group:</strong> ${d.blood_group}</p>
                                    <p class="mb-1"><strong>Donation Date:</strong> ${d.donation_date}</p>
                                    ${bagNums}
                                </div>
                                <p class="text-muted small mb-0">
                                    <i class="fa fa-info-circle"></i> Medical and statutory regulations strictly prohibit deleting a donor record whose blood has already been transfused/issued to patients.
                                </p>
                            </div>
                        `,
                        confirmButtonText: 'Understood',
                        confirmButtonColor: '#3085d6'
                    });
                    return;
                }

                // Condition B: Bag NOT issued -> Can be deleted, but show all warnings
                let warningsHtml = '';

                // Step status warning
                warningsHtml += `<li class="mb-1"><strong>Registration Status:</strong> <span class="badge bg-secondary text-white">${d.step}</span></li>`;

                // Serology testing
                if (stages.bg_tested || stages.ttd_tested) {
                    warningsHtml += `<li class="mb-1 text-warning"><strong>Testing Records:</strong> ${stages.bg_tested ? 'Blood Group Validated' : ''} ${stages.ttd_tested ? '• TTD Validated' : ''} (Will be deleted)</li>`;
                }

                // Components created
                if (stages.components_created) {
                    const compList = stages.components_list.length > 0 ? stages.components_list.join(', ') : 'Generated';
                    warningsHtml += `<li class="mb-1 text-warning"><strong>Components Created:</strong> ${stages.components_count} unit(s) [${compList}] (Will be removed)</li>`;
                } else {
                    warningsHtml += `<li class="mb-1 text-muted"><strong>Components Created:</strong> None</li>`;
                }

                // Stock details
                if (stages.stock_created) {
                    warningsHtml += `<li class="mb-1 text-warning"><strong>Stock Inventory:</strong> ${stages.stock_count} item(s) in un-issued blood stock (Will be deleted from stock)</li>`;
                }

                // Non-issued patient allocation
                if (stages.has_allocations) {
                    warningsHtml += `<li class="mb-1 text-danger"><strong>Patient Allocation:</strong> ${stages.allocation_count} un-issued reservation(s) exists (Reservation will be removed)</li>`;
                }

                Swal.fire({
                    title: '<span style="color:#d33;">Warning: Permanent Deletion</span>',
                    html: `
                        <div class="text-left p-2" style="font-size: 13.5px; line-height: 1.6;">
                            <p class="text-dark mb-2">
                                You are about to permanently delete donor <b>${d.name}</b> (Unique No: <b>${d.unique_number}</b>).
                            </p>
                            <div class="alert alert-warning mb-2 py-2">
                                <i class="fa fa-exclamation-triangle"></i> <strong>Safe Check:</strong> No blood bags have been issued to any patient. Permanent deletion is permitted.
                            </div>
                            <div class="bg-light p-2 rounded mb-2 border">
                                <ul class="pl-3 mb-0" style="padding-left: 20px;">
                                    ${warningsHtml}
                                </ul>
                            </div>
                            <p class="text-danger font-weight-bold mb-0" style="font-size: 13px;">
                                ⚠️ This operation CANNOT be undone. All associated journeys, un-issued stock entries, and component records will be permanently erased.
                            </p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fa fa-trash"></i> Yes, Permanently Delete',
                    cancelButtonText: 'Cancel'
                }).then((confirmResult) => {
                    if (confirmResult.isConfirmed) {
                        const form = document.getElementById('adminPermanentDeleteForm');
                        form.action = deleteUrl;
                        form.submit();
                    }
                });

            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Unable to communicate with the server to check donor status.'
                });
            });
        });
    });
</script>