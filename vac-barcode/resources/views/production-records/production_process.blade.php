<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Production Record Process</title>


</head>
<body class="dashboard dashboard_1">
    <x-sidebar />
    <div id="content">
        <x-header />
       

        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                            <h2>Production Record Process</h2>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            
                <!-- Work Order, Operation Code, and QR Code Section -->
                <div class="p-4 mb-4 shadow border rounded" style="background-color: white;">
<form action="{{ route('scan.barcodes.store') }}" method="POST">
    @csrf
    <div class="row mb-4">
        <div class="col-md-4">
            <label for="work_order_no">Work Order No:</label>
            <select class="form-control" id="work_order_no" name="work_order_no" disabled>
                <option value="{{$workOrder}}">{{$workOrder}}</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="operation_code">Operation Code:</label>
            <select class="form-control" id="operation_code" name="operation_code" disabled>
                <option value="{{$operationNo}}">{{$operationNo}}</option>
            </select>
        </div>
        
        @if($operationNo === 'OP_10')

        {{-- Hidden value used by JS & backend --}}
        <!--<input type="hidden" id="page_no_hidden" name="page_no" value="{{ $pageNo }}">-->
    
        {{-- Visible (disabled) dropdown for UI --}}
        <!--<div class="col-md-4">-->
        <!--    <label>Page No:</label>-->
        <!--    <select class="form-control" >-->
        <!--        <option value="{{ $pageNo }}">Page {{ $pageNo }}</option>-->
        <!--    </select>-->
        <!--</div>-->
        
  <div class="col-md-4" id="pageSelectWrapper">
    <label>Page No:</label>

    <!-- KEEP THIS (IMPORTANT) -->
    <input type="hidden" id="page_no_hidden" name="page_no" value="{{ $pageNo }}">

    <select class="form-control" id="page_no">
        <option value="">Select Page</option>
    </select>
</div>
    
    @endif
    

    </div>

    <div class="row mb-2">
        <div class="col-8">
            <label for="scanInput">Scan Item:</label>
            <input type="text" id="scanInput" class="form-control" name="scanInput" autofocus>
            
        </div>
    </div>
</form>
  <div class="row">
        <div class="col-md-4">
            <a href="{{route('production.index')}}"><button type="submit" class="btn btn-primary">Back</button></a>
            <button type="button" class="btn btn-secondary" id="refreshButton">Refresh</button>
        </div>
    
    </div>
    <script>
    window.onload = function() {
        // Focus on the scan input field when the page loads or reloads
        const scanInput = document.getElementById('scanInput');
        if (scanInput) {
            scanInput.focus();
        }
    };
</script>
                </div>

              <!-- Table Section -->
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2>Production Records</h2>
                </div>
            </div>
            <div class="padding_infor_info">
              <!-- Button Section -->
<div class="mb-3 d-flex justify-content-end">
    <button class="btn btn-secondary me-2" id="manualEntryBtn" data-bs-toggle="modal" data-bs-target="#manualEntryModal">Manual Entry</button>
    <button class="btn btn-warning" id="editLastQuantityBtn">Edit Last Quantity</button>
</div>






 @if($operationNo === 'OP_10')
 <a href="{{ route('export.scannedRecords', ['wo_no' => $workOrder, 'op_code' => $operationNo , 'page_no' =>  $pageNo ]) }}" class="btn btn-success me-2">Export to ERP Excel</a>
 
 <a href="{{ route('export.productionPDF', ['wo_no' => $workOrder, 'op_code' => $operationNo , 'page_no' => $pageNo ]) }}" class="btn btn-danger me-2">Export to PDF</a>

<a href="{{ route('export.production.Excel', ['wo_no' => $workOrder, 'op_code' => $operationNo , 'page_no' => $pageNo]) }}" class="btn btn-primary">Export to Excel</a>
@else 
<a href="{{ route('export.scannedRecords', ['wo_no' => $workOrder, 'op_code' => $operationNo]) }}" class="btn btn-success me-2">Export to ERP Excel</a>

<a href="{{ route('export.productionPDF', ['wo_no' => $workOrder, 'op_code' => $operationNo]) }}" class="btn btn-danger me-2">Export to PDF</a>

<a href="{{ route('export.production.Excel', ['wo_no' => $workOrder, 'op_code' => $operationNo]) }}" class="btn btn-primary">Export to Excel</a>
 @endif
                 

                <div class="table-responsive-sm">
                           <div class="mb-3 d-flex justify-content-end align-items-center" style="width: fit-content; float:right">
    <label for="searchInput" class="me-2 mb-0">Search:</label>
    <input type="text" id="searchInput" class="form-control" placeholder="Search records..." style="width: 300px;">
</div>
                    <table class="table" id="records_table">
                        <thead>
                            <tr>
                                <th>S. No</th>
                                <th>WO No.</th>
                                <th>Part No.</th>
                                <th>PO No.</th>
                                <th>SO No</th>
                                <th>Line No</th>
                                <th>Operation No</th>
                                <th>Quantity</th>
                                <th>Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($scannedRecords as $record)
                              <tr data-id="{{ $record->id }}"> <!-- Corrected from data-id== to data-id= -->
                <td>{{ $loop->iteration }}</td>
                <td>{{ $record->wo_no }}</td>
                <td>{{ $record->part_no }}</td>
                <td>{{ $record->po_no }}</td>
                <td>{{ $record->so_no }}</td>
                 <td>{{ $record->line_no }}</td>
                <td>{{ $record->operation_no }}</td>
                <td class="quantity">{{ $record->quantity }}</td>
             <td>
    {{ \Carbon\Carbon::parse($record->updated_at)->format('d M Y, h:i A') }}
    <br>
    <small class="text-muted">
        ({{ \Carbon\Carbon::parse($record->updated_at)->diffForHumans() }})
    </small>
</td>
            </tr>
                            @empty
                                <!--<tr>-->
                                <!--    <td colspan="6">No records found.</td>-->
                                <!--</tr>-->
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Manual Entry -->
<!-- Modal for Manual Entry -->
<!-- <div class="modal fade" id="manualEntryModal" tabindex="-1" aria-labelledby="manualEntryModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title" id="manualEntryModalLabel">Manual Entry</h5>-->
<!--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
<!--            </div>-->
<!--            <div class="modal-body">-->
<!--                <form id="manualEntryForm">-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalWorkOrderNo" class="form-label">Work Order No</label>-->
<!--                        <select class="form-control" id="modalWorkOrderNo" name="wo_no" required>-->
<!--                            <option value="">Select Work Order No</option>-->
<!--                            @foreach($woNo as $temp)-->
<!--                                <option value="{{ $temp->wo_no }}" {{ old('wo_no') == $temp->wo_no ? 'selected' : '' }}>-->
<!--                                    {{ $temp->wo_no }}-->
<!--                                </option>-->
<!--                            @endforeach-->
<!--                        </select>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalOperationCode" class="form-label">Operation No</label>-->
<!--                        <select class="form-control" id="modalOperationCode" name="operation_no" required>-->
<!--                            <option value="">Select Operation Code</option>-->
<!--                        </select>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalPartNo" class="form-label">Part No</label>-->
<!--                        <input type="text" class="form-control" id="modalPartNo" name="part_no" required>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalPartNo" class="form-label">Po No</label>-->
<!--                        <input type="text" class="form-control" id="modalPoNo" name="po_no" required>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalSONo" class="form-label">SO No</label>-->
<!--                        <input type="text" class="form-control" id="modalSONo" name="so_no" required>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalSONo" class="form-label">Line No</label>-->
<!--                        <input type="text" class="form-control" id="modalSONo" name="line_no" required>-->
<!--                    </div>-->
<!--                    <div class="mb-3">-->
<!--                        <label for="modalQuantity" class="form-label">Quantity</label>-->
<!--                        <input type="number" class="form-control" id="modalQuantity" name="quantity" required>-->
<!--                    </div>-->
                    <!-- Add other fields as necessary -->
<!--                </form>-->
<!--            </div>-->
<!--            <div class="modal-footer">-->
<!--                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>-->
<!--                <button type="button" class="btn btn-primary" id="saveManualEntryBtn">Save</button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- Modal for Manual Entry -->
<div class="modal fade" id="manualEntryModal" tabindex="-1" aria-labelledby="manualEntryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="manualEntryModalLabel">Manual Entry</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="manualEntryForm">
          <div class="mb-3">
            <label for="modalWorkOrderNo" class="form-label">Work Order No</label>
            <select class="form-control" id="modalWorkOrderNo" name="wo_no" required>
              <option value="">Select Work Order No</option>
              @foreach($woNo as $temp)
                <option value="{{ $temp->wo_no }}" {{ old('wo_no') == $temp->wo_no ? 'selected' : '' }}>
                  {{ $temp->wo_no }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="modalOperationCode" class="form-label">Operation No</label>
            <select class="form-control" id="modalOperationCode" name="operation_no" required>
              <option value="">Select Operation Code</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="modalPartNo" class="form-label">Part No</label>
            <input type="text" class="form-control" id="modalPartNo" name="part_no" required>
          </div>

          <div class="mb-3">
            <label for="modalPoNo" class="form-label">PO No</label>
            <input type="text" class="form-control" id="modalPoNo" name="po_no" required>
          </div>

          <div class="mb-3">
            <label for="modalSONo" class="form-label">SO No</label>
            <input type="text" class="form-control" id="modalSONo" name="so_no" required>
          </div>

          <div class="mb-3">
            <label for="modalLineNo" class="form-label">Line No</label>
            <input type="text" class="form-control" id="modalLineNo" name="line_no" required>
          </div>

          <div class="mb-3">
            <label for="modalQuantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="modalQuantity" name="quantity" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="saveManualEntryBtn">Save</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal for Edit Quantity -->
<!-- Add this section for the Edit Quantity Modal -->
<div class="modal fade" id="editQuantityModal" tabindex="-1" aria-labelledby="editQuantityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editQuantityModalLabel">Edit Quantity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editQuantityForm">
                    <div class="mb-3">
                        <label for="edit_quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="edit_quantity" name="quantity" required>
                        <input type="hidden" id="edit_record_id" name="record_id">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="updateQuantityBtn">Update</button>
            </div>
        </div>
    </div>
</div>
            </div>

            <x-footer />
        </div>
    </div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<!-- Custom CSS -->
<style>
.hidden-field {
    visibility: hidden;
}
</style>
<script>

function formatDateTime(dateString) {
    const date = new Date(dateString);

    // Format: 24 Mar 2026, 02:30 PM
    const options = {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    };

    const formatted = date.toLocaleString('en-GB', options);

    // Time ago (simple version)
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);

    let timeAgo = '';
    if (diff < 60) timeAgo = `${diff} seconds ago`;
    else if (diff < 3600) timeAgo = `${Math.floor(diff / 60)} minutes ago`;
    else if (diff < 86400) timeAgo = `${Math.floor(diff / 3600)} hours ago`;
    else timeAgo = `${Math.floor(diff / 86400)} days ago`;

    return `
        ${formatted}
        <br>
        <small class="text-muted">(${timeAgo})</small>
    `;
}
$(document).ready(function () {

    const pageWrapper = $('#pageSelectWrapper');
    const pageSelect  = $('#page_no');

    let woNo = $('#work_order_no').val();
    let operationCode = $('#operation_code').val();
    let selectedPage = $('#page_no_hidden').val(); // 👈 Laravel value

    // reset
    pageWrapper.addClass('hidden-field');
    pageSelect.html('<option value="">Select Page</option>');

    if (operationCode === 'OP_10' && woNo) {

        fetch(`/get-no-of-pages?work_order_no=${woNo}`)
            .then(res => res.json())
            .then(data => {

                let totalPages = parseInt(data.no_of_pages);

                if (totalPages > 0) {

                    for (let i = 1; i <= totalPages; i++) {

                        let selected = (i == selectedPage) ? 'selected' : '';

                        pageSelect.append(
                            `<option value="${i}" ${selected}>Page ${i}</option>`
                        );
                    }

                    // show dropdown
                    pageWrapper.removeClass('hidden-field');
                }
            })
            .catch(err => console.error(err));
    }

    // 👉 update hidden input when user changes
    pageSelect.on('change', function () {
        $('#page_no_hidden').val($(this).val());
    });

});
</script>
<script>
$(document).ready(function () {

    $('#page_no').on('change', function () {

        let pageNo = $(this).val();
        let woNo = $('#work_order_no').val();
        let operationCode = $('#operation_code').val();

        if (!pageNo) return;

        // update hidden
        $('#page_no_hidden').val(pageNo);

        $.ajax({
            url: '/get-records-by-page',
            type: 'GET',
            data: {
                work_order_no: woNo,
                operation_code: operationCode,
                page_no: pageNo
            },
            success: function (data) {

                let tableBody = $('#records_table tbody');
                tableBody.empty();

                if (data.length > 0) {

                    $.each(data, function (index, record) {

                        tableBody.append(`
                            <tr data-id="${record.id}">
                                <td>${index + 1}</td>
                                <td>${record.wo_no}</td>
                                <td>${record.part_no}</td>
                                <td>${record.po_no}</td>
                                <td>${record.so_no}</td>
                                <td>${record.line_no}</td>
                                <td>${record.operation_no}</td>
                                <td class="quantity">${record.quantity}</td>
                              <td>${formatDateTime(record.updated_at)}</td>
                            </tr>
                        `);
                    });

                } else {
                    tableBody.html(`
                        <tr>
                            <td colspan="9">No records found</td>
                        </tr>
                    `);
                }
            },
            error: function () {
                alert('Error loading data');
            }
        });

    });

});
</script>
<script>
    
$(document).ready(function () {
    function initializeSelect2InModal() {
        $('#modalWorkOrderNo, #modalOperationCode').select2({
            dropdownParent: $('#manualEntryModal'), // important for modal dropdown
            placeholder: "Select an option",
            allowClear: true,
            width: '100%' // ensures it matches Bootstrap
        });
    }

    // Initialize select2 when modal is shown
    $('#manualEntryModal').on('shown.bs.modal', function () {
        initializeSelect2InModal();
    });

    // Dynamic Operation Code based on Work Order
    $('#modalWorkOrderNo').on('change', function () {
        var woNo = $(this).val();
        if (woNo) {
            $.ajax({
                url: "{{ route('get.operation.codes') }}",
                type: "GET",
                data: { wo_no: woNo },
                success: function (data) {
                    var $operationCode = $('#modalOperationCode');
                    $operationCode.empty().append('<option value="">Select Operation Code</option>');
                    $.each(data, function (key, value) {
                        $operationCode.append('<option value="' + value.operation_code + '">' + value.operation_code + '</option>');
                    });

                    $operationCode.trigger('change.select2'); // refresh select2
                }
            });
        } else {
            $('#modalOperationCode').empty().append('<option value="">Select Operation Code</option>');
        }
    });
});
</script>
<style>
    .select2-container--default .select2-selection--single {
        background-color: #fff ! important;
         border: 0px solid #aaa !important;
        border-radius: 4px ! important;
    }

</style>
<script>
    document.getElementById('scanInput').addEventListener('keypress', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Prevent default form submission

            // Get selected values
            const workOrderNo = document.getElementById('work_order_no').value;
            const operationCode = document.getElementById('operation_code').value;
            const pageNoInput = document.getElementById('page_no_hidden');
const pageNo = pageNoInput ? pageNoInput.value : null;

            const scannedCode = this.value.trim(); // Get scanned value from input field

            // Simple validation before sending the request
            if (!workOrderNo || !operationCode || !scannedCode) {
                alert('Please select Work Order No, Operation Code, and scan a barcode.');
                return;
            }

            // Send AJAX request
            fetch("{{ route('scan.barcodes.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    work_order_no: workOrderNo,
                    operation_code: operationCode,
                    scanInput: scannedCode,
                    page_no: pageNo,
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // alert(data.success);
                    this.value = ''; // Clear the input field after successful submission
                    location.reload(); // Reload the page to reflect changes
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    });
</script>



<script>
    $(document).ready(function() {
        // Initialize Select2 with form-control class styling
        $('#work_order_no').select2({
            placeholder: "Select Work Order No",
            allowClear: true
        }).next('.select2-container').addClass('form-control');

        $('#operation_code').select2({
            placeholder: "Select Operation Code",
            allowClear: true
        }).next('.select2-container').addClass('form-control');

   $('#page_no').select2({
            placeholder: "Select Page No",
            allowClear: true
        }).next('.select2-container').addClass('form-control');
    });
</script>

<script>
    $(document).ready(function() {
        $('#work_order_no').on('change', function() {
            var woNo = $(this).val();
            if (woNo) {
                $.ajax({
                    url: "{{ route('get.operation.codes') }}",  // Route to fetch operation codes
                    type: "GET",
                    data: { wo_no: woNo },
                    success: function(data) {
                        $('#operation_code').empty().append('<option value="">Select Operation Code</option>');
                        $.each(data, function(key, value) {
                            $('#operation_code').append('<option value="' + value.operation_code + '">' + value.operation_code + '</option>');
                        });
                    }
                });
            } else {
                $('#operation_code').empty().append('<option value="">Select Operation Code</option>');
            }
        });
    });
</script>
<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Set up CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Open manual entry modal
        $('#manualEntryBtn').on('click', function() {
            $('#manualEntryForm')[0].reset(); // Clear input fields for new entry
            $('#manualEntryModal').modal('show');
        });

        // Save Manual Entry
        $('#saveManualEntryBtn').on('click', function() {
            // Gather data from the modal form
            const data = $('#manualEntryForm').serialize();

            // Send data via AJAX
            $.ajax({
                url: "{{ route('manual.entry.store') }}", // Your route
                type: 'POST',
                data: data,
                success: function(response) {
                    // Show success message
                    // alert(response.success);
                    
                    // Update the table with the new records
                    let newRows = '';
                    $.each(response.records, function(index, record) {
                        newRows += `<tr>
                            <td>${index + 1}</td>
                            <td>${record.wo_no}</td>
                            <td>${record.part_no}</td>
                            <td>${record.po_no}</td>
                            <td>${record.so_no}</td>
                            <td>${record.line_no}</td>
                            <td>${record.operation_no}</td>
                            <td>${record.quantity}</td>
                            <td>${record.created_at}</td>
                        </tr>`;
                    });
                    $('#records_table tbody').html(newRows); // Update table body
                    $('#manualEntryModal').modal('hide'); // Close modal
                     location.reload();
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    for (const error in errors) {
                        errorMessage += errors[error].join(' ') + '\n';
                    }
                  alert(xhr.responseJSON.message);  // Display validation errors
                }
            });
        });
    });
</script>
<script>
  $(document).ready(function() {
    // Handle edit last quantity button click
    $('#editLastQuantityBtn').on('click', function() {
        const firstRow = $('#records_table tbody tr').first(); // Get the first row
        const recordId = firstRow.data('id'); // Get record ID from data attribute
        const quantity = firstRow.find('.quantity').text(); // Get quantity

        // Populate the modal input field with the quantity
        $('#edit_quantity').val(quantity);
        $('#edit_record_id').val(recordId); // Set record ID for the update

        // Show the modal
        $('#editQuantityModal').modal('show');
    });

    // Handle quantity update
    $('#updateQuantityBtn').on('click', function() {
        const data = $('#editQuantityForm').serialize(); // Gather data from the modal form

        // Send data via AJAX to update the quantity
        $.ajax({
            url: "{{ route('update.quantity') }}", // Your route to handle update
            type: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    // Show success message dynamically from the response
                    alert(response.message);

                    // Update the quantity in the table
                    const newQuantity = $('#edit_quantity').val();
                    $('#records_table tbody tr').first().find('.quantity').text(newQuantity); // Update quantity in the first row

                    // Reload the window to reflect changes
                    location.reload(); // Refresh the page

                    $('#editQuantityModal').modal('hide'); // Close the modal
                } else {
                    // Show error message dynamically from the response
                    alert(response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred. Please try again.';

                // Handle validation errors or custom error messages
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        errorMessage = '';
                        for (const key in xhr.responseJSON.errors) {
                            if (xhr.responseJSON.errors.hasOwnProperty(key)) {
                                errorMessage += xhr.responseJSON.errors[key].join(' ') + '\n';
                            }
                        }
                    } else if (xhr.responseJSON.message) {
                        // Set errorMessage to the server message if available
                        errorMessage = xhr.responseJSON.message;
                    }
                }

                // Display error message from server response
                alert(errorMessage);
            }
        });
    });
});
</script>
<script>
    $(document).ready(function() {
        $('#searchInput').on('keyup', function() {
            var searchValue = $(this).val().toLowerCase();
            $('#records_table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(searchValue) > -1);
            });
        });
    });
</script>
<script>
document.getElementById('refreshButton').addEventListener('click', function() {
    location.reload(); // Refresh the page
});
</script>

<script>
$(document).ready(function () {

    // $('#page_no').on('change', function () {

    //     let pageNo = $(this).val();
    //     let woNo = $('#work_order_no').val();
    //     let operationCode = $('#operation_code').val();

    //     if (!pageNo) return;

    //     // update hidden field
    //     $('#page_no_hidden').val(pageNo);

    //     // AJAX CALL
    //     $.ajax({
    //         url: '/get-records-by-page',
    //         type: 'GET',
    //         data: {
    //             work_order_no: woNo,
    //             operation_code: operationCode,
    //             page_no: pageNo
    //         },
    //         success: function (data) {

    //             let tableBody = $('#records_table tbody');
    //             tableBody.empty();

    //             if (data.length > 0) {

    //                 $.each(data, function (index, record) {

    //                     let row = `
    //                         <tr data-id="${record.id}">
    //                             <td>${index + 1}</td>
    //                             <td>${record.wo_no}</td>
    //                             <td>${record.part_no}</td>
    //                             <td>${record.po_no}</td>
    //                             <td>${record.so_no}</td>
    //                             <td>${record.line_no}</td>
    //                             <td>${record.operation_no}</td>
    //                             <td class="quantity">${record.quantity}</td>
    //                             <td>${record.updated_at}</td>
    //                         </tr>
    //                     `;

    //                     tableBody.append(row);
    //                 });

    //             } else {
    //                 tableBody.append(`
    //                     <tr>
    //                         <td colspan="9">No records found</td>
    //                     </tr>
    //                 `);
    //             }
    //         },
    //         error: function (err) {
    //             console.error(err);
    //         }
    //     });

    // });

});
</script>
</body>
</html>
