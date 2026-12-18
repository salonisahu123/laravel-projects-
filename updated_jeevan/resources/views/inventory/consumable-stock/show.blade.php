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
                <h4 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Edit Consumables Stock</h4>
                
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" value="{{ $consumable->product_name }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Invoice No</label>
                    <input type="text" class="form-control" value="{{ $consumable->invoice_no ?? '-' }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Invoice Date</label>
                    <input type="text" class="form-control" 
                           value="{{ $consumable->invoice_date ? \Carbon\Carbon::parse($consumable->invoice_date)->format('d-m-Y') : '-' }}" 
                           disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Quantity</label>
                    <input type="number" class="form-control" value="{{ $consumable->quantity }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Threshold</label>
                    <input type="number" class="form-control" value="{{ $consumable->threshold }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Balance</label>
                    <input type="number" class="form-control" value="{{ $consumable->balance }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Batch Number</label>
                    <input type="text" class="form-control" value="{{ $consumable->batch_number ?? '-' }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Expiry Date</label>
                    <input type="text" class="form-control" 
                           value="{{ $consumable->expiry ? \Carbon\Carbon::parse($consumable->expiry)->format('d-m-Y') : '-' }}" 
                           disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Manufacturer</label>
                    <input type="text" class="form-control" value="{{ $consumable->manufacturer ?? '-' }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Purchased From</label>
                    <input type="text" class="form-control" value="{{ $consumable->purchased_from ?? '-' }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Created At</label>
                    <input type="text" class="form-control" 
                           value="{{ $consumable->created_at ? $consumable->created_at->format('d-m-Y h:i A') : '-' }}" 
                           disabled>
                </div>
            </div>
        </div>
    </div>

        <a href="{{ route('inventory.consumableStockIndex', $company) }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back
        </a>
   
</div>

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

</body>
