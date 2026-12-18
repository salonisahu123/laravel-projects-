<style>
    .fa { color:#fff; }
    .text-primary{
    font-size:20px !important;
    font-weight:700 !important;
    color:#000!important;
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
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
{{-- ================= GOVERNMENT APPROVALS ================= --}}
<form method="POST" action="{{ route('legal.report.store',['company'=>$company]) }}" enctype="multipart/form-data">
@csrf
<div class="border rounded p-4 mb-4 bg-white shadow-sm">
<h5 class="text-primary mb-3" style="color:#000 !important;">Government Approvals</h5>

<div class="table-responsive mb-4"><table class="table table-bordered" id="govtTable">
<thead>
<tr>
    <th style="width: 60px;">Sr</th>
    <th width="30%">Approval Type</th>
    <th>License No</th>
    <th>Expiry Date</th>
    <th>Document</th>
    <th width="50">Action</th>
</tr>
</thead>
<tbody>
@php $govtRows = old('govt.type', ['']); @endphp
@foreach($govtRows as $i => $val)
<tr>
    <td class="text-center align-middle sr-number">{{ $i + 1 }}</td>

{{-- APPROVAL TYPE --}}
<td>
    <div class="d-flex gap-2">
        <select name="govt[type][]"
                class="form-control select-approval">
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

{{-- LICENSE --}}
<td>
    <input name="govt[license][]"
           class="form-control "
           value="{{ old("govt.license.$i") }}">

    @error("govt.license.$i")
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

{{-- EXPIRY --}}
<td>
    <input type="date"
           name="govt[expiry][]"
           class="form-control "
           value="{{ old("govt.expiry.$i") }}">

    @error("govt.expiry.$i")
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

{{-- FILE --}}
<td>
    <input type="file"
           name="govt[file][]"
           class="form-control ">

    @error("govt.file.$i")
        <small class="text-danger">{{ $message }}</small>
    @enderror
</td>

<td class="text-center">
    <button type="button" class="btn btn-dark btn-sm removeRow">
        <i class="fa fa-times text-white"></i>
    </button>
</td>

</tr>
@endforeach
</tbody>

</table></div>

<button type="button" id="addGovtRow" class="btn btn-info btn-sm mb-4">
+ Add More
</button>

<div class="d-flex justify-content-end gap-3 mt-2">
    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary px-4">Back</a>
    <button type="submit" class="btn btn-primary px-4">Save</button>
</div>
</div>
</form>

{{-- ================= STAFF DOCUMENTS ================= --}}
<form method="POST" action="{{ route('legal.report.Staff.doc',['company'=>$company]) }}" enctype="multipart/form-data">
@csrf
<div class="border rounded p-4 mb-4 bg-white shadow-sm">
<h5 class="text-primary mb-3" style="color:#000 !important;">Staff Documents</h5>

<div class="table-responsive mb-4"><table class="table table-bordered" id="staffTable">
<thead>
<tr>
    <th style="width: 60px;">Sr</th>
    <th width="25%">Staff</th>
    <th>Role</th>
    <th>Document Type</th>
    <th>Document</th>
    <th width="50">Action</th>
</tr>
</thead>
<tbody>
@php
    $rows = old('staff.staff_name', ['']);
@endphp

@foreach ($rows as $i => $row)
<tr>
    <td class="text-center align-middle sr-number">{{ $i + 1 }}</td>

    {{-- STAFF NAME --}}
    <td>
        <input name="staff[staff_name][]"
               class="form-control "
               value="{{ old("staff.staff_name.$i") }}"
               placeholder="e.g. Staff Name">

        <input type="hidden"
               name="staff[user_id][]"
               value="{{ Auth::user()->id }}">

        @error("staff.staff_name.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- ROLE --}}
    <td>
        <input name="staff[role_id][]"
               class="form-control"
               value="{{ old("staff.role_id.$i") }}"
               placeholder="e.g. Role Name">

        @error("staff.role_id.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- DOCUMENT TYPE --}}
    <td>
        <input name="staff[doc_type][]"
               class="form-control "
               value="{{ old("staff.doc_type.$i") }}"
               placeholder="e.g. Appointment Letter">

        @error("staff.doc_type.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- FILE --}}
    <td>
        <input type="file"
               name="staff[file][]"
               class="form-control ">

        @error("staff.file.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    <td class="text-center">
        <button type="button" class="btn btn-dark btn-sm removeRow">
            <i class="fa fa-times text-white"></i>
        </button>
    </td>

</tr>
@endforeach
</tbody>

</table></div>

<button type="button" id="addStaffRow" class="btn btn-info btn-sm mb-4">
+ Add More
</button>

<div class="d-flex justify-content-end gap-3 mt-2">
    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary px-4">Back</a>
    <button type="submit" class="btn btn-primary px-4">Save</button>
</div>
</div>
</form>

{{-- ================= CALIBRATION DOCUMENTS ================= --}}
<form method="POST" action="{{ route('legal.report.calibration.doc',['company'=>$company]) }}" enctype="multipart/form-data">
@csrf
<div class="border rounded p-4 mb-4 bg-white shadow-sm">
<h5 class="text-primary mb-3" style="color:#000 !important;">Calibration</h5>



<div class="table-responsive mb-4"><table class="table table-bordered" id="calibrationTable">
<thead>
<tr>
    <th style="width: 60px;">Sr</th>
    <th>Machine Name</th>
    <th>Calibration Done On</th>
    <th>Calibration Expiry</th>
    <th>Calibration Done By</th>
    <th>Document</th>
    <th width="50">Action</th>
</tr>
</thead>

<tbody>
@php
    $calRows = old('machine_name', ['']);
@endphp

@foreach($calRows as $i => $row)
<tr>
    <td class="text-center align-middle sr-number">{{ $i + 1 }}</td>

    {{-- Machine Name --}}
    <td>
        <input type="text"
               name="machine_name[]"
               class="form-control"
               value="{{ old("machine_name.$i") }}"
               placeholder="Machine Name">

        @error("machine_name.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- Calibration Done On --}}
    <td>
        <input type="date"
               name="calibration_done_on[]"
               class="form-control "
               value="{{ old("calibration_done_on.$i") }}">

        @error("calibration_done_on.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- Calibration Expiry --}}
    <td>
        <input type="date"
               name="calibration_expiry[]"
               class="form-control"
               value="{{ old("calibration_expiry.$i") }}">

        @error("calibration_expiry.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- Calibration Done By --}}
    <td>
        <input type="text"
               name="calibration_done_by[]"
               class="form-control "
               value="{{ old("calibration_done_by.$i") }}"
               placeholder="Engineer / Agency Name">

        @error("calibration_done_by.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    {{-- Calibration Document --}}
    <td>
        <input type="file"
               name="calibration_document[]"
               class="form-control ">

        @error("calibration_document.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    <td class="text-center">
        <button type="button" class="btn btn-dark btn-sm removeRow">
            <i class="fa fa-times text-white"></i>
        </button>
    </td>

</tr>
@endforeach
</tbody>

</table></div>

<button type="button" id="addCalibrationRow" class="btn btn-info btn-sm mb-4">
    + Add More
</button>

<div class="d-flex justify-content-end gap-3 mt-2">
    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary px-4">Back</a>
    <button type="submit" class="btn btn-primary px-4">Save</button>
</div>
</div>
</form>

{{-- ================= NEW QC REPORTS ================= --}}
<form method="POST" action="{{ route('newqc.store',['company'=>$company]) }}" enctype="multipart/form-data">
@csrf

{{-- HIDDEN AUTH DATA --}}
<input type="hidden" name="user_id" value="{{ Auth::id() }}">

<div class="border rounded p-4 mb-4 bg-white shadow-sm" id="qcReportsFormSection" style="scroll-margin-top: 100px;">
<h5 class="text-primary mb-3" style="color:#000 !important;"> QC Reports</h5>

<div class="table-responsive mb-4"><table class="table table-bordered" id="newQcTable">
<thead>
<tr>
    <th style="width: 60px;">Sr</th>
    <th>Report Name</th>
    <!--<th>Blood Group</th>-->
    <th>Expiry Date</th>
    <th>Document</th>
    <th width="50">Action</th>
</tr>
</thead>

<tbody>
@php $rows = old('report_name', ['']); @endphp
@foreach($rows as $i => $row)
<tr>
    <td class="text-center align-middle sr-number">{{ $i + 1 }}</td>
    <td>
        <input type="hidden"
       name="blood_group_name[]"
       value="{{ Auth::user()->blood_bank_name }}">

        <input type="text"
               name="report_name[]"
               class="form-control"
               value="{{ old("report_name.$i") }}"
               placeholder="QC Report Name">
        @error("report_name.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
           <input type="hidden"
               name="blood_group_name[]"
               class="form-control"
               value="{{ Auth::user()->blood_bank_name }}"
               placeholder="">
                
    </td>

    
     
      
    

    <td>
        <input type="date"
               name="expiry_date[]"
               class="form-control"
               value="{{ old("expiry_date.$i") }}">
        @error("expiry_date.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    <td>
        <input type="file"
               name="report_file[]"
               class="form-control">
        @error("report_file.$i")
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </td>

    <td class="text-center">
        <button type="button" class="btn btn-dark btn-sm removeRow">
            <i class="fa fa-times text-white"></i>
        </button>
    </td>
</tr>
@endforeach
</tbody>
</table></div>

<button type="button" id="addNewQcRow" class="btn btn-info btn-sm mb-4">
+ Add More
</button>

<div class="d-flex justify-content-end gap-3 mt-2">
    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary px-4">Back</a>
    <button type="submit" class="btn btn-primary px-4">Save</button>
</div>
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
function updateSrNumbers(tableId) {
    let rows = document.querySelectorAll('#' + tableId + ' tbody tr');
    rows.forEach((row, index) => {
        let srCell = row.querySelector('.sr-number');
        if (srCell) {
            srCell.textContent = index + 1;
        }
    });
}

document.getElementById('addNewQcRow').onclick = function () {
    let row = document.querySelector('#newQcTable tbody tr').cloneNode(true);

    row.querySelectorAll('input[type="text"], input[type="date"], input[type="file"]').forEach(i => {
        i.value = '';
    });

    row.querySelectorAll('small').forEach(s => s.remove());

    document.querySelector('#newQcTable tbody').appendChild(row);
    updateSrNumbers('newQcTable');
};

document.addEventListener('click', function (e) {
    if (e.target.closest('.removeRow')) {
        let rows = document.querySelectorAll('#newQcTable tbody tr');
        if (rows.length > 1) {
            e.target.closest('tr').remove();
            updateSrNumbers('newQcTable');
        }
    }
});
</script>


<script>
document.getElementById('addQcRow').onclick = function () {
    let row = document.querySelector('#qcTable tbody tr').cloneNode(true);

    row.querySelectorAll('input[type="file"]').forEach(i => i.value = '');
    row.querySelectorAll('small').forEach(s => s.remove());

    document.querySelector('#qcTable tbody').appendChild(row);
};

document.addEventListener('click', function (e) {
    if (e.target.closest('.removeRow')) {
        let rows = document.querySelectorAll('#qcTable tbody tr');
        if (rows.length > 1) {
            e.target.closest('tr').remove();
        }
    }
});
</script>


<script>
document.getElementById('addGovtRow').onclick = () => {
    let row = document.querySelector('#govtTable tbody tr').cloneNode(true);
    row.querySelectorAll('input').forEach(i=>i.value='');
    row.querySelectorAll('select').forEach(s=>s.selectedIndex=0);
    document.querySelector('#govtTable tbody').appendChild(row);
    updateSrNumbers('govtTable');
};

document.getElementById('addStaffRow').onclick = () => {
    let row = document.querySelector('#staffTable tbody tr').cloneNode(true);
    row.querySelectorAll('input').forEach(i=>i.value='');
    row.querySelectorAll('select').forEach(s=>s.selectedIndex=0);
    document.querySelector('#staffTable tbody').appendChild(row);
    updateSrNumbers('staffTable');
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
        let tableId = tbody.closest('table').id;
        if(tbody.querySelectorAll('tr').length > 1){
            e.target.closest('tr').remove();
            updateSrNumbers(tableId);
        }
    }
});
</script>
<script>
document.getElementById('addCalibrationRow').addEventListener('click', function () {
    let tableBody = document.querySelector('#calibrationTable tbody');
    let newRow = tableBody.rows[0].cloneNode(true);

    newRow.querySelectorAll('input').forEach(input => {
        input.value = '';
    });

    tableBody.appendChild(newRow);
    updateSrNumbers('calibrationTable');
});

document.addEventListener('click', function (e) {
    if (e.target.closest('.removeRow')) {
        let rows = document.querySelectorAll('#calibrationTable tbody tr');
        if (rows.length > 1) {
            e.target.closest('tr').remove();
            updateSrNumbers('calibrationTable');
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
