<style>
    .custom-file {
    width: 100%;
}

.custom-file-input {
    height: 48px;
    cursor: pointer;
}

.custom-file-label {
    height: 48px;
    line-height: 34px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.custom-file-label::after {
    height: 46px;
    line-height: 34px;
}

</style>

<body class="">
<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        <div class="content">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-md-12">

                        <div class="card main-card">

                            <div class="card-header">

                                <h4 class="card-title mb-1">
                                    <i class="fa fa-folder-open mr-2"></i>PGN Library
                                </h4>
                                <p class="text-muted small mb-0">Upload and manage PGN game archives level-wise</p>

                            </div>

                            <div class="card-body">

                                @if(session('success'))
                                    <div class="alert alert-success">
                                        <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                                    </div>
                                @endif

                                <div class="filter-container mb-4">
                                    <h5 class="font-weight-bold text-dark mb-3">
                                        <i class="fa fa-upload text-success mr-1"></i> Upload PGN Archive
                                    </h5>
                                    <form action="{{ route('admin.pgn.store') }}"
                                          method="POST"
                                          enctype="multipart/form-data">

                                        @csrf

                                        <div class="row align-items-end">

                                            <div class="form-group col-md-5 mb-2">
                                                <label class="font-weight-bold small">Level <span class="text-danger">*</span></label>

                                                <select name="level" class="form-control" required>
                                                    <option value="">-- Select Level --</option>
                                                    <option value="Novice">Novice</option>
                                                    <option value="Beginner">Beginner</option>
                                                    <option value="Advanced Beginner">Advanced Beginner</option>
                                                    <option value="Intermediate">Intermediate</option>
                                                    <option value="Advanced Intermediate">Advanced Intermediate</option>
                                                    <option value="Advanced">Advanced</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-5 mb-2">
                                                <label class="font-weight-bold small">PGN ZIP File <span class="text-danger">*</span></label>

                                                <div class="custom-file">
                                                    <input
                                                        type="file"
                                                        class="custom-file-input"
                                                        id="zip_file"
                                                        name="zip_file"
                                                        accept=".zip"
                                                        required>

                                                    <label class="custom-file-label" for="zip_file">
                                                        Choose ZIP file
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-md-2 mb-2">
                                                <button class="btn btn-unified-add w-100">
                                                    <i class="fa fa-upload mr-1"></i> Upload
                                                </button>
                                            </div>

                                        </div>

                                    </form>
                                </div>

                                <div class="table-responsive mt-3">

                                    <table class="table unified-table table-hover align-middle">

                                        <thead>

                                        <tr>

                                            <th style="width: 50px;">#</th>

                                            <th>Level</th>

                                            <th>ZIP Archive</th>

                                            <th style="width: 100px; text-align: center;">Action</th>

                                        </tr>

                                        </thead>

                                        <tbody>

                                        @forelse($libraries as $index=>$library)

                                            <tr>

                                                <td>{{ $index+1 }}</td>

                                                <td><span class="badge badge-info px-2 py-1 font-weight-bold">{{ $library->level }}</span></td>

                                                <td>

                                                    <a href="{{ asset('assets/pgn_zip/'.$library->zip_file) }}"
                                                       class="text-primary font-weight-bold text-decoration-none">

                                                        <i class="fa fa-file-archive mr-1 text-warning"></i> {{ $library->zip_file }}

                                                    </a>

                                                </td>

                                                <td style="text-align: center;">

                                                    <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                                        <a href="{{ asset('assets/pgn_zip/'.$library->zip_file) }}"
                                                           class="btn btn-action action-view"
                                                           title="Download ZIP">
                                                            <i class="fa fa-download"></i>
                                                        </a>

                                                        <form method="POST"
                                                              action="{{ route('admin.pgn.destroy',$library->id) }}"
                                                              class="d-inline">

                                                            @csrf

                                                            @method('DELETE')

                                                            <button class="btn btn-action action-delete"
                                                                    title="Delete Archive"
                                                                    onclick="return confirm('Delete this PGN file?')">

                                                                <i class="fa fa-trash"></i>

                                                            </button>

                                                        </form>
                                                    </div>

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td colspan="4"
                                                    class="text-center text-muted py-4">

                                                    No PGN Uploaded yet

                                                </td>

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

        </div>

        <x-admin-footer />

    </div>

</div>

<script>

    $('#zip_file').on('change', function () {
    $(this).next('.custom-file-label').html(this.files[0].name);
});
</script>


</body>