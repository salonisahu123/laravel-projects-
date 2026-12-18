<style>
.fa {
  color: #fff;
}

/* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 35px !important;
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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body>
     @php
   use App\Helpers\PermissionHelper;
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
    data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed"
    data-boxed-layout="full">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">
            @if(
    PermissionHelper::check('issue_consumbles_stock_add') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
            <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Issue Report</h3>
                
<div class="mt-4">

    <form id="issueStockForm" method="POST" action="{{ route('consumables.issuestock.store', ['company' => $company]) }}">
        @csrf

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40%;">Product</th>
                        <th style="width: 20%;">Available Quantity</th>
                        <th style="width: 20%;">Issue Quantity <span class="text-danger">*</span></th>
                        <th style="width: 20%;">Issue Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 35%;">
                            <select class="form-control product-select" name="product_id" id="product_id" required>
                                <option value="" selected disabled>Select Product</option>
                                @foreach($consumables as $item)
                                    <option value="{{ $item->id }}" data-qty="{{ $item->quantity }}">
                                        {{ $item->product_name }} (Available: {{ $item->quantity }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control available-qty" readonly placeholder="0">
                        </td>
                        <td>
                            <input type="number" name="issue_qty" class="form-control" min="1" required placeholder="Enter qty">
                        </td>
                        <td>
                            <input type="date" name="issue_date" class="form-control" value="{{ date('Y-m-d') }}" readonly>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pt-3 mb-3" style="float:right; margin-top: -20px;">
            <button type="submit" class="btn btn-primary float-end">
                Issue Stock
            </button>
        </div>
    </form>
</div>


            </div>
        </div>
    </div>
</div>
@endif
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-title">Issued Report</h3>
                                    
                                    </div>

                            <div class="table-responsive mt-4">

    <table id="export_table" class="table table-striped table-bordered text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>S.No.</th>
                <th>Product Name</th>
                <th>Available Quantity</th>
                <th>Issue Quantity</th>
                <th>Issue Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($issues as $index => $issue)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="text-align:left">{{ $issue->product_name }}</td>
                    <td>{{ $issue->available_qty }}</td>
                    <td>{{ $issue->issue_qty }}</td>
                    <td>{{ \Carbon\Carbon::parse($issue->issue_date)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No issued records found.</td>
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

        <x-footer />
    </div>
</div>


    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attach SweetAlert to all delete forms
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // stop normal form submission
            
            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // proceed with delete
                }
            });
        });
    });
});
</script>
</script>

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
