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

<h4 class="card-title mb-3">Edit Staff Document</h4>

<form method="POST"
      action="{{ route('staff.document.update',['company' => $company, 'id'=>$staffDoc->id ]) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row mb-3">
    <div class="col-md-4">
        <label>Staff</label>
        <input type="text"
               class="form-control"
               value="{{ $staffDoc->staff_name }}"
               >
    </div>

    <div class="col-md-4">
        <label>Role</label>
        <input type="text"
               class="form-control"
               value="{{ $staffDoc->role_id }}"
               >
    </div>

    <div class="col-md-4">
        <label>Document Type</label>
        <input type="text"
               name="document_type"
               class="form-control"
               value="{{ $staffDoc->document_type }}">
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <label>Replace Document</label>
        <input type="file" name="document" class="form-control">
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
