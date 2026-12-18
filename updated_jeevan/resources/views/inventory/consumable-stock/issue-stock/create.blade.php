<style>
.fa {
  color: #fff;
}

/* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 40px !important;
    display: flex;
    align-items: center;
    font-size: 16px;  
    color: black;
}
.select2-results__option {
    padding: 6px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important; 
    color: white !important;
}
.select2-container--default .select2-selection--multiple {
    min-height: 44px;
    padding: 4px;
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
                <h4 class="card-title">Issue Consumable Stock</h4>
                
<div class="container mt-4">

    <form id="issueStockForm" method="POST" action="{{ route('consumables.issuestock.store', ['company' => $company]) }}">
        @csrf

        <div class="card shadow-sm p-4 mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
          
                            <label for="product_id" class="form-label">Select Product</label>
                            <select class="form-control product-select" name="product_id" id="product_id" required>
                                <option value="" selected disabled>Select Product</option>
                                @foreach($consumables as $item)
                                    <option value="{{ $item->product_name }}" data-qty="{{ $item->quantity }}">
                                        {{ $item->product_name }} (Available: {{ $item->quantity }})
                                    </option>
                                @endforeach
                            </select>
               
                </div>

                <div class="col-md-3">
                    <label class="form-label">Available Quantity</label>
                    <input type="number" class="form-control available-qty" readonly placeholder="0">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Issue Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="issue_qty" class="form-control" min="1" required placeholder="Enter qty">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Issue Date</label>
                    <input type="date" name="issue_date" class="form-control" value="{{ date('Y-m-d') }}" readonly>
                </div>

            </div>
        </div>

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-check"></i> Issue Stock
            </button>
            <a href="{{ route('inventory.consumableStockIndex', $company) }}" class="btn btn-dark">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
    </form>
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
    <!-- Select2 CSS -->
    <!-- If you use Select2, make sure you included Select2 JS/CSS BEFORE this script. -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // find select (by id first, then by class)
    const select = document.getElementById('product_id') || document.querySelector('.product-select');
    const availableInput = document.querySelector('.available-qty');

    if (!select) {
        console.error('Product select not found. Selector used: #product_id or .product-select');
        return;
    }
    if (!availableInput) {
        console.error('Available qty input not found. Selector used: .available-qty');
        return;
    }

    // helper to update available qty from currently selected option
    function updateQtyFromTarget(target) {
        const sel = target || select;
        const opt = sel.selectedOptions ? sel.selectedOptions[0] : sel.options[sel.selectedIndex];
        const qty = opt ? opt.getAttribute('data-qty') : null;
        availableInput.value = qty !== null ? qty : '';
    }

    // plain change event (works for standard <select>)
    select.addEventListener('change', function (e) {
        updateQtyFromTarget(e.target);
    });

    // If jQuery is present, also bind delegated handlers (useful with Select2)
    if (window.jQuery) {
        // when Select2 triggers an event
        $(document).on('select2:select select2:clear change', '#product_id, .product-select', function (e) {
            updateQtyFromTarget(e.target);
        });

        // if select already has a value on load, reflect it
        $(function () {
            updateQtyFromTarget(select);
        });
    } else {
        // no jQuery: update once on load (for pre-selected value)
        updateQtyFromTarget(select);
    }

    // Debug helper: log change values (remove in production)
    select.addEventListener('change', function () {
        console.log('Selected option:', select.value, select.selectedOptions[0]);
        console.log('Available qty now:', availableInput.value);
    });
});
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>
$(document).ready(function() {
    $('.product-select').select2({
        placeholder: "Search and select a product",
        allowClear: true,
        width: '100%'
    });
});
</script>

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
</body>
