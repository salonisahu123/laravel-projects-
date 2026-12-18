<style>
    .fa { color:#fff; }


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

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

<h4 class="card-title mb-3">Edit Calibration</h4>

<form method="POST"
      action="{{ route('calibration.update',['company' => $company, 'id'=>$calibration->id ]) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row mb-3">

    {{-- MACHINE NAME --}}
    <div class="col-md-4">
        <label class="form-label">Machine Name</label>
        <input type="text"
               name="machine_name"
               class="form-control @error('machine_name') is-invalid @enderror"
               value="{{ old('machine_name', $calibration->machine_name) }}">

        @error('machine_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- CALIBRATION DONE ON --}}
    <div class="col-md-4">
        <label class="form-label">Calibration Done On</label>
        <input type="date"
               name="calibration_done_on"
               class="form-control @error('calibration_done_on') is-invalid @enderror"
               value="{{ old('calibration_done_on', $calibration->calibration_done_on) }}">

        @error('calibration_done_on')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- CALIBRATION EXPIRY --}}
    <div class="col-md-4">
        <label class="form-label">Calibration Expiry</label>
        <input type="date"
               name="calibration_expiry"
               class="form-control @error('calibration_expiry') is-invalid @enderror"
               value="{{ old('calibration_expiry', $calibration->calibration_expiry) }}">

        @error('calibration_expiry')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="row mb-3">

    {{-- CALIBRATION DONE BY --}}
    <div class="col-md-6">
        <label class="form-label">Calibration Done By</label>
        <input type="text"
               name="calibration_done_by"
               class="form-control @error('calibration_done_by') is-invalid @enderror"
               value="{{ old('calibration_done_by', $calibration->calibration_done_by) }}">

        @error('calibration_done_by')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- DOCUMENT --}}
    <div class="col-md-6">
        <label class="form-label">Replace Document</label>
        <input type="file"
               name="calibration_document"
               class="form-control @error('calibration_document') is-invalid @enderror">

        @error('calibration_document')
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
