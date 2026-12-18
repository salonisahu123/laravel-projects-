<style>
    .fa { color:#fff; }


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

@php
use App\Helpers\PermissionHelper;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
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

<div class="card">
<div class="card-body">

<h4 class="card-title mb-3">Edit Government Approval</h4>

<!--<form method="POST"-->
<!--      action="{{ route('legal.report.update',['company' => $company, 'id'=>$approval->id ]) }}"-->
<!--      enctype="multipart/form-data">-->
<!--@csrf-->
<!--@method('PUT')-->

<!--<div class="row mb-3">-->
<!--    <div class="col-md-4">-->
<!--        <label>Approval Type</label>-->
<!--        <select class="form-control" disabled>-->
<!--            <option>{{ $approval->type->name }}</option>-->
<!--        </select>-->
<!--    </div>-->

<!--    <div class="col-md-4">-->
<!--        <label>License No</label>-->
<!--        <input type="text"-->
<!--               name="license_number"-->
<!--               class="form-control"-->
<!--               value="{{ $approval->license_number }}">-->
<!--    </div>-->

<!--    <div class="col-md-4">-->
<!--        <label>Expiry Date</label>-->
<!--        <input type="date"-->
<!--               name="expiry_date"-->
<!--               class="form-control"-->
<!--               value="{{ $approval->expiry_date }}">-->
<!--    </div>-->
<!--</div>-->

<!--<div class="mb-3">-->
<!--    <label>Replace Document</label>-->
<!--    <input type="file" name="document" class="form-control">-->
<!--</div>-->

<!--<div class="d-flex justify-content-end gap-3">-->
<!--    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary">Back</a>-->
<!--    <button class="btn btn-primary">Update</button>-->
<!--</div>-->

<!--</form>-->
<form method="POST"
      action="{{ route('legal.report.update',['company' => $company, 'id'=>$approval->id ]) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row mb-3">

    {{-- APPROVAL TYPE (READ ONLY) --}}
    <div class="col-md-4">
        <label class="form-label">Approval Type</label>
        <select class="form-control" disabled>
            <option>{{ $approval->type->name }}</option>
        </select>
    </div>

    {{-- LICENSE NUMBER --}}
    <div class="col-md-4">
        <label class="form-label">License No</label>
        <input type="text"
               name="license_number"
               class="form-control "
               value="{{ old('license_number', $approval->license_number) }}">

        @error('license_number')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- EXPIRY DATE --}}
    <div class="col-md-4">
        <label class="form-label">Expiry Date</label>
        <input type="date"
               name="expiry_date"
               class="form-control "
               value="{{ old('expiry_date', $approval->expiry_date) }}">

        @error('expiry_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">Replace Document</label>
        <input type="file"
               name="document"
               class="form-control ">

        @error('document')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-3">
    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary">Back</a>
    <button class="btn btn-primary px-4">Save</button>
</div>

</form>

</div>
</div>

</div>
<x-footer />
</div>
</div>
</body>
