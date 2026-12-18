<style>
    .fa {
        color: #fff;
    }
    .btn-space {
    margin-right: 15px;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body>
<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
    data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed"
    data-boxed-layout="full">

    <x-header />
    <x-sidebar />

  @php
   use App\Helpers\PermissionHelper;
   @endphp
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="card-title mb-0">Consumables Stock</h3>

    <div>
         @if(
    PermissionHelper::check('issue_consumbles_stock_add') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        <a href="{{ route('inventory.issueStockIndex', ['company' => $company]) }}" class="btn btn-danger btn-space">
            + Issued Report
        </a>
        @endif
               @if(
    PermissionHelper::check('consumbles_stock_add') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        <a href="{{ route('inventory.consumableStockCreate', ['company' => $company]) }}" class="btn btn-danger">
            + Add Consumables
        </a>
        @endif
    </div>
</div>



                            <div class="table-responsive">
                              <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
            <th >Product Name</th>
            <th>Quantity</th>
            <th>Threshold</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody  class="text-center">
        @forelse($consumables as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align:left">
                    <a href="{{ route('consumables.stock.show', ['company' => $company, 'id' => $item->id]) }}">
                    {{ $item->product_name }}
                    </a>
                    </td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->threshold }}</td>
                <td>
                    <!-- ✅ Edit Button -->
                        <a href="{{ route('consumables.stock.edit', ['company' => $company, 'id' => $item->id]) }}">
                            <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
                                <i class="fa fa-edit"></i>
                            </button>
                        </a>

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
                <td colspan="7" class="text-center text-muted">No data available</td>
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

</body>
