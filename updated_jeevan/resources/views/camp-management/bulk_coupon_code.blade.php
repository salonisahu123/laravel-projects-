<style>
    .fa { color:#fff; }
</style>

@php
use App\Helpers\PermissionHelper;
$user = Auth::user();

$company = strtolower(
    preg_replace('/[\s_]+/', '', $user->blood_bank_name ?? '')
);

$canadd = PermissionHelper::check('camp_registration_add')
    || strtolower($user->is_admin) === 'admin'
    || strtolower($user->role_id) === 'admin';
@endphp

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<body>

<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

<x-header />
<x-sidebar />

<div class="page-wrapper">
<div class="container-fluid">

<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="card-title">Bulk Coupon Codes</h3>

    @if($canadd)
    <button class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#bulkCouponModal">
        + Bulk Coupon
    </button>
    @endif
</div>

<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Camp Name</th>
    <th>Camp Date</th>
    <th>Total Coupons</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
@forelse($couponGroups as $i => $row)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $row->camp->camp_name ?? '' }}</td>
    <td>{{ \Carbon\Carbon::parse($row->start_date)->format('d-m-Y') }}</td>
    <td>{{ $row->total }}</td>
    <td>
        <a href="{{ route('coupons.download', [$company,$row->camp_id,$row->start_date]) }}"
           class="btn btn-sm btn-success"
           title="Download Excel">
            <i class="fa fa-download"></i>
        </a>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">No Coupon Records Found</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</div>

</div>
<x-footer />
</div>
{{-- ================= MODAL ================= --}}
<div class="col-md-6">
  <div class="modal fade " id="bulkCouponModal">
<div class="modal-dialog modal-dialog-centered">
<form method="POST" action="{{ route('coupons.store.bulk',$company) }}" style="width: 500px;">
@csrf

<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Generate Bulk Coupons</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Camp</label>
<select name="camp_id" class="form-control mb-2" required>
    <option value="">Select Camp</option>
    @foreach($camps as $camp)
        <option value="{{ $camp->id }}">
            {{ $camp->camp_name }} ({{ $camp->camp_date }})
        </option>
    @endforeach
</select>

<label>No of Coupons</label>
<input type="number"
       name="no_of_code"
       class="form-control mb-2"
       min="1" max="1000"
       required>

<label>Start Date</label>
<input type="date" name="start_date" class="form-control mb-2" required>

<label>Expiry Date</label>
<input type="date" name="expiry_date" class="form-control" required>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-primary">Generate</button>
</div>

</div>
</form>
</div>
</div>  
</div>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon:'success',
    title:'Success',
    text:"{{ session('success') }}"
});
</script>
@endif

</body>
