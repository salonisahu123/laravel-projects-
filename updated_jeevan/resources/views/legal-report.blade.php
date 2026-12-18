<style>
    .fa { color:#fff; }
</style>

@php
use App\Helpers\PermissionHelper;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

$canAdd = PermissionHelper::check('legal_report_add')
    || strtolower(Auth::user()->is_admin) === 'admin'
    || strtolower(Auth::user()->role_id) === 'admin';
@endphp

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

            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">
                                <h4 class="card-title">Legal Report </h4>
                            </div>

@if($canAdd)
<form method="POST"
      action="{{ route('legal.report.store',['company'=>$company]) }}"
      enctype="multipart/form-data">
@csrf

{{-- ================= GOVERNMENT APPROVALS ================= --}}
<h5 class="text-primary mb-2">Government Approvals</h5>

<table class="table table-bordered" id="govtTable">
<thead>
<tr>
    <th width="30%">Approval Type</th>
    <th>License No</th>
    <th>Expiry Date</th>
    <th>Document</th>
    <th width="50"></th>
</tr>
</thead>
<tbody>

@php $govtRows = old('govt.type', [null]); @endphp
@foreach($govtRows as $i => $val)
<tr>
<td>
    <div class="d-flex gap-2">
        <select name="govt[type][]" class="form-control select-approval">
            <option value="">-- Select Approval Type --</option>
            @foreach($approvalTypes as $type)
                <option value="{{ $type->id }}"
                    {{ old("govt.type.$i") == $type->id ? 'selected':'' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>

        <button type="button"
                class="btn btn-danger btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addApprovalTypeModal">
            <i class="fa fa-plus"></i>
        </button>
    </div>

    @error("govt.type.$i")
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

<td>
    <input name="govt[license][]" class="form-control"
           value="{{ old("govt.license.$i") }}">
</td>

<td>
    <input type="date" name="govt[expiry][]" class="form-control"
           value="{{ old("govt.expiry.$i") }}">
</td>

<td>
    <input type="file" name="govt[file][]" class="form-control">
</td>

<td class="text-center">
    <button type="button" class="btn btn-dark btn-sm removeRow">
                    <i class="fa fa-times text-white"></i>
                </button>
    <!--<button type="button" class="btn btn-sm btn-danger removeRow">-->
    <!--    <i class="fa fa-trash"></i>-->
    <!--</button>-->
</td>
</tr>
@endforeach

</tbody>
</table>

<button type="button" id="addGovtRow" class="btn btn-info btn-sm mb-4">
+ Add More
</button>

<hr>

{{-- ================= STAFF DOCUMENTS ================= --}}
<h5 class="text-primary mb-2">Staff Documents</h5>

<table class="table table-bordered" id="staffTable">
<thead>
<tr>
    <th width="25%">Staff</th>
    <th>Role</th>
    <th>Document Type</th>
    <th>Document</th>
    <th width="50"></th>
</tr>
</thead>
<tbody>
<tr>
<td>
    <select name="staff[user_id][]" class="form-control staff-select">
        <option value="">Select Staff</option>
        @foreach($staffs as $staff)
            <option value="{{ $staff->id }}"
                data-role-id="{{ $staff->role_id }}"
                data-role-name="{{ $staff->role->role_name ?? '' }}">
                {{ $staff->name }}
            </option>
        @endforeach
    </select>
</td>

<td>
    <input type="text" class="form-control roleName" readonly>
    <input type="hidden" name="staff[role_id][]">
</td>

<td>
    <input name="staff[doc_type][]" class="form-control"
           placeholder="e.g. Appointment Letter">
</td>

<td>
    <input type="file" name="staff[file][]" class="form-control">
</td>

<td class="text-center">
        <button type="button" class="btn btn-dark btn-sm removeRow">
                    <i class="fa fa-times text-white"></i>
                </button>
    <!--<button type="button" class="btn btn-sm btn-danger removeRow">-->
    <!--    <i class="fa fa-trash"></i>-->
    <!--</button>-->
</td>
</tr>
</tbody>
</table>

<button type="button" id="addStaffRow" class="btn btn-info btn-sm">
+ Add More
</button>

<div class="text-end mt-4">
    <button type="submit" class="btn btn-success px-4">
        Save Legal Report
    </button>
</div>

</form>
@else
<div class="alert alert-warning text-center">
    You do not have permission to add Legal Reports.
</div>
@endif

                        </div>
                    </div>

                </div>
            </div>

        </div>
        <x-footer />
    </div>
</div>

{{-- ================= SCRIPTS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

<script>
document.getElementById('addGovtRow').onclick = () => {
    let row = document.querySelector('#govtTable tbody tr').cloneNode(true);
    row.querySelectorAll('input').forEach(i=>i.value='');
    row.querySelectorAll('select').forEach(s=>s.selectedIndex=0);
    document.querySelector('#govtTable tbody').appendChild(row);
};

document.getElementById('addStaffRow').onclick = () => {
    let row = document.querySelector('#staffTable tbody tr').cloneNode(true);
    row.querySelectorAll('input').forEach(i=>i.value='');
    row.querySelectorAll('select').forEach(s=>s.selectedIndex=0);
    document.querySelector('#staffTable tbody').appendChild(row);
};

document.addEventListener('change', e => {
    if(e.target.classList.contains('staff-select')){
        let opt = e.target.options[e.target.selectedIndex];
        let row = e.target.closest('tr');
        row.querySelector('.roleName').value = opt.dataset.roleName || '';
        row.querySelector('input[name="staff[role_id][]"]').value = opt.dataset.roleId || '';
    }
});

document.addEventListener('click', e => {
    if(e.target.closest('.removeRow')){
        let tbody = e.target.closest('tbody');
        if(tbody.querySelectorAll('tr').length > 1){
            e.target.closest('tr').remove();
        }
    }
});
</script>

{{-- ================= ADD APPROVAL TYPE MODAL ================= --}}
<div class="modal fade" id="addApprovalTypeModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">Add Approval Type</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <label class="form-label">
        Approval Type Name <span class="text-danger">*</span>
    </label>
    <input type="text" id="approvalTypeName" class="form-control">
    <small id="approvalTypeError" class="text-danger d-none"></small>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-success" id="saveApprovalTypeBtn">Save</button>
</div>

</div>
</div>
</div>

<script>
document.getElementById('saveApprovalTypeBtn').addEventListener('click', function(){
    let name = document.getElementById('approvalTypeName').value.trim();
    let err  = document.getElementById('approvalTypeError');

    err.classList.add('d-none');

    if(!name){
        err.innerText = 'Approval type name is required';
        err.classList.remove('d-none');
        return;
    }

    fetch("{{ route('approval.type.store',['company'=>$company]) }}",{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Content-Type':'application/json'
        },
        body:JSON.stringify({name})
    })
    .then(r=>r.json())
    .then(d=>{
        document.querySelectorAll('.select-approval').forEach(sel=>{
            sel.add(new Option(d.name,d.id,true,true));
        });
        document.getElementById('approvalTypeName').value='';
        bootstrap.Modal.getInstance(
            document.getElementById('addApprovalTypeModal')
        ).hide();
    });
});
</script>

</body>
