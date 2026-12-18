<style>
.fa {
  color: #fff;
}
.btn-danger {
    color: #fff;
    background-color: #e7211c;
    border-color: #e7211c;
    border-radius: 0px !important;
}
.table td {
    padding: 2px !important;
    vertical-align: middle !important;
}
.table th {
    padding: 6px 4px !important;
    font-size: 13px !important;
}
.tight-input {
    padding: 2px 4px !important;
    font-size: 12px !important;
    width: 100% !important;
}
.qty-input { min-width: 50px; }
.date-input { min-width: 95px; }
.product-select-wrapper { min-width: 180px; }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<body>
     @php
   use App\Helpers\PermissionHelper;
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

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
<div class="row">
    <div class="col-12">
       
        <div class="card">
              @if(
    PermissionHelper::check('consumbles_stock_add') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
            <div class="card-body">
                <h4 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Create Consumables Stock</h4>
                
           <div class="mt-4">

    <form id="consumablesStockForm" method="POST" action="{{ route('consumables.stock.store', ['company' => $company]) }}">
        @csrf

        <hr class="mt-4 mb-4">

        <div class="table-responsive mb-4">
          <table class="table table-bordered align-middle text-center">
            <thead>
              <tr>
                <th style="width: 22%;">Product</th>
                <th style="width: 8%;">Inv</th>
                <th style="width: 10%;">Date</th>
                <th style="width: 7%;">Quantity</th>
                <th style="width: 10%;">Batch</th>
                <th style="width: 10%;">Exp.</th>
                <th style="width: 13%;">Mfr.</th>
                <th style="width: 10%;">Supplier</th>
                <th style="width: 5%;">Threshold</th>
                <th style="width: 5%;">Action</th>
              </tr>
            </thead>
            <tbody id="productRowContainer">
              <tr class="product-entry-row">
                  <td>
    <div class="input-group product-select-wrapper">
            <select class="form-control product-select" name="product_name[]" id="productSelect"
        style="height:30px !important; line-height:30px; padding:2px 4px; font-size:12px;">
        <!--<select class="form-control product-select" name="product_name[]">-->
            <option value="">Select Product</option>
        </select>

        <button type="button" class="btn btn-danger" onclick="openProductModal()" style="padding: 2px 6px;">
            <i class="fa fa-plus"></i>
        </button>
    </div>

    @error('product_name.0')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

<!--                <td>-->
<!--<div class="input-group">-->

<!--    <select class="form-control product-select" name="product_name[]" id="productSelect"-->
<!--        style="height:30px !important; line-height:30px; padding:2px 8px; font-size:14px;">-->
        
<!--        <option value="" selected disabled>Select Product</option>-->

<!--    </select>-->

<!--    <button type="button" class="btn btn-danger" onclick="openProductModal()">-->
<!--        <i class="fa fa-plus"></i>-->
<!--    </button>-->

<!--</div>-->


<!--                </td>-->
                <td><input type="text" class="form-control tight-input" name="invoice_no[]" placeholder="Inv #"></td>
                <td><input type="date" class="form-control tight-input date-input" name="invoice_date[]"></td>
                <!--<td><input type="number" class="form-control form-control-sm" name="quantity[]" min="1"  placeholder="Qty"></td>-->
                <td>
    <input type="number" class="form-control tight-input qty-input" name="quantity[]" min="1" placeholder="Qty">
    @error('quantity.0')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

                <td><input type="text" class="form-control tight-input" name="batch_number[]" placeholder="Batch"></td>
                <td><input type="date" class="form-control tight-input date-input" name="expiry[]"></td>
                <td><input type="text" class="form-control tight-input" name="manufacturer[]" placeholder="Mfr."></td>
                <td><input type="text" class="form-control tight-input" name="purchased_from[]" placeholder="Supplier"></td>
                <td><input type="number" class="form-control tight-input qty-input" name="threshold[]" min="0" placeholder="Limit"></td>
                <td>
                  <button type="button" class="btn btn-primary btn-sm add-product-row">
                    <i class="fas fa-plus"></i>
                  </button>
                  <button type="button" class="btn btn-dark btn-sm remove-product-row" style="display:none;">
                    <i class="fa fa-times"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="pt-3 mb-3" style="float:right; margin-top: -20px;
">
            <button type="submit" class="btn btn-primary float-end">
                Save Consumables Stock
            </button>
        </div>
    </form>
    
            </div>
    </div>

@endif
        <div class="card">
            <div class="card-body">
                <h4 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Consumable Report</h4>
   <div class="table-responsive" style="margin-top: 10px;">
                              <table id="export_table" class="table table-striped table-bordered">
    <thead>
    <tr>
        <th style="width: 4%;">S.No.</th>
        <th style="width: 18%;">Product Name</th>
        <th style="width: 8%;">Invoice No</th>
        <th style="width: 9%;">Invoice Date</th>
        <th style="width: 6%;">Quantity</th>
        <th style="width: 8%;">Batch No</th>
        <th style="width: 9%;">Expiry</th>
        <th style="width: 12%;">Manufacturer</th>
        <th style="width: 10%;">Supplier</th>
        <th style="width: 6%;">Threshold</th>
        <th style="width: 5%;">Balance</th>
        <th style="width: 5%;">Action</th>
    </tr>
</thead>
<tbody class="text-center">
@forelse($consumables as $index => $item)
    <tr>

        <td>{{ $index + 1 }}</td>

        <td style="text-align:left">
            <a href="{{ route('consumables.stock.show', ['company' => $company, 'id' => $item->id]) }}">
                {{ $item->product_name }}
            </a>
        </td>

        <td style="text-align:left">{{ $item->invoice_no }}</td>
        <td>{{ $item->invoice_date }}</td>
        <td>{{ $item->quantity }}</td>
        <td style="text-align:left">{{ $item->batch_number }}</td>
        <td>{{ $item->expiry }}</td>
        <td style="text-align:left">{{ $item->manufacturer }}</td>
        <td style="text-align:left">{{ $item->purchased_from }}</td>
        <td>{{ $item->threshold }}</td>
        <td>{{ $item->balance }}</td>

        <td>
            <!-- Edit -->
            <a href="{{ route('consumables.stock.edit', ['company' => $company, 'id' => $item->id]) }}">
                <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
                    <i class="fa fa-edit"></i>
                </button>
            </a>

            <!-- Delete -->
            <form action="{{ route('consumables.stock.destroy', ['company' => $company, 'id' => $item->id]) }}" 
                  method="POST" 
                  class="delete-form d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" data-toggle="tooltip" title="Delete Record">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
        </td>

    </tr>
@empty
    <tr>
        <td colspan="12" class="text-center text-muted">No data available</td>
    </tr>
@endforelse
</tbody>

</table>

                            </div> 
            </div>
        </div>
    </div>
</div>
 </div>


<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Product</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
            <label for="newProductName">Product Name <span class="text-danger">*</span></label>
            <input type="text" id="newProductName" class="form-control" placeholder="Enter Product Name">
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="saveProductBtn">Save</button>
        <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>-->
<!-- ✅ Your Dynamic Row Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    /**
     * Function to add a new Consumables Product row.
     */
    function addProductRow() {
        const container = document.getElementById('productRowContainer');
        const lastRow = container.querySelector('.product-entry-row:last-child');
        if (!lastRow) return;

        // Clone the last row
        const newRow = lastRow.cloneNode(true);

        // Remove validation/error styling
        newRow.querySelectorAll('[class*="is-invalid"]').forEach(el => el.classList.remove('is-invalid'));
        newRow.querySelectorAll('small.text-danger').forEach(el => el.remove());

        // Clear all input/select values
        newRow.querySelectorAll('input, select').forEach(input => {
            input.value = '';
            if (input.tagName === 'SELECT') input.selectedIndex = 0;
        });

        // Hide Add (+) button on cloned rows
        const addButton = newRow.querySelector('.add-product-row');
        if (addButton) addButton.style.display = 'none';

        // Show Remove (×) button on cloned rows
        const removeButton = newRow.querySelector('.remove-product-row');
        if (removeButton) removeButton.style.display = 'inline-block';

        // Append cloned row below the existing rows
        container.appendChild(newRow);
    }

    /**
     * Handle Add (+) button click dynamically
     */
    document.addEventListener('click', function (e) {
        if (e.target.closest('.add-product-row')) {
            addProductRow();
        }
    });

    /**
     * Handle Remove (×) button click dynamically
     */
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-product-row')) {
            const rowToRemove = e.target.closest('.product-entry-row');
            const totalRows = document.querySelectorAll('.product-entry-row').length;

            if (rowToRemove && totalRows > 1) {
                rowToRemove.remove();
            } else if (rowToRemove) {
                // If only one row left, clear its fields instead of removing it
                rowToRemove.querySelectorAll('input, select').forEach(input => {
                    input.value = '';
                    if (input.tagName === 'SELECT') input.selectedIndex = 0;
                });
            }

            // Ensure the first row always keeps the + button and hides the remove button
            const firstRow = document.querySelector('.product-entry-row:first-child');
            if (firstRow) {
                const firstAddBtn = firstRow.querySelector('.add-product-row');
                const firstRemoveBtn = firstRow.querySelector('.remove-product-row');
                if (firstAddBtn) firstAddBtn.style.display = 'inline-block';
                if (firstRemoveBtn) firstRemoveBtn.style.display = 'none';
            }
        }
    });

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

    // Change event: update organiser name
    campSelect.addEventListener('change', function () {
        let organiser = this.options[this.selectedIndex].getAttribute('data-organiser') || '';
        organiserInput.value = organiser;
    });

    // Pre-fill on page load (for old() values in case of validation error)
    if (campSelect.value) {
        let selectedOption = campSelect.options[campSelect.selectedIndex];
        organiserInput.value = selectedOption.getAttribute('data-organiser') || '';
    }
});
</script>
<script>
$(document).ready(function() {
    $('#productSelect').select2({
        placeholder: "-- Select Product --",
        allowClear: true
    });
});
</script>
<script>
function openProductModal() {
    $('#addProductModal').modal('show');
}

$('#saveProductBtn').click(function() {

    let name = $('#newProductName').val().trim();

    if (!name) {
        alert("Please enter product name.");
        return;
    }

    // Check uniqueness locally before submitting
    let exists = false;
    $('#productSelect option').each(function() {
        if ($(this).text().trim().toLowerCase() === name.toLowerCase()) {
            exists = true;
            return false; // break loop
        }
    });

    if (exists) {
        alert("This product already exists in the list.");
        return;
    }

    $.ajax({
        url: "/{{ $company }}/products",         // <-- Store route
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            name: name
        },
        success: function(response) {

            if (response.success) {

                // Add new product to dropdown
                $('#productSelect').append(`
                    <option value="${response.product.name}" selected>
                        ${response.product.name}
                    </option>
                `);

                // Refresh Select2
                $('#productSelect').trigger('change');

                $('#addProductModal').modal('hide');
                $('#newProductName').val('');
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.message ?? "Something went wrong");
        }
    });

});

// Load all products on page load
function loadProducts() {
    $.get(`/{{ $company }}/products/list`, function(data) {
        $('#productSelect').empty().append('<option value="">Select Product</option>');

        data.forEach(product => {
            $('#productSelect').append(`
                <option value="${product.name}">${product.name}</option>
            `);
        });
    });
}

$(document).ready(function() {
    loadProducts();
    
    $('#productSelect').select2({
        placeholder: "Select Product",
        width: "100%"
    });
});
</script>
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

<!-- Buttons CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
<!-- Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {
    $('#export_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ]
    });
});
</script>

</body>
