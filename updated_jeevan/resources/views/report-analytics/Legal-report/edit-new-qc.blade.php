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

<h4 class="card-title mb-3">Edit New QC Report</h4>

<form method="POST"
      action="{{ route('newqc.update', ['company' => $company, 'id' => $report->id]) }}"
      enctype="multipart/form-data">
@csrf


<div class="row mb-3">
    <div class="col-md-4">
        <label>Report Name</label>
        <input type="text"
               name="report_name"
               class="form-control"
               value="{{ $report->report_name }}">
                <input type="hidden"
               class="form-control"  name="blood_group_name"
               value="{{ $report->blood_group_name }}"
               >
                 @error('report_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4">
        <label>Expiry Date</label>
        <input type="date"
               name="expiry_date"
               class="form-control"
               value="{{ $report->expiry_date }}">
                @error('expiry_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
      <div class="col-md-4">
        <label>Replace Report File</label>
        <input type="file"
               name="report_file"
               class="form-control">
                @error('report_file')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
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
