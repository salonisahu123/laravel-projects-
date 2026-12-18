<body class="">
<div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
        <x-admin-header />

        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card main-card">
                        <div class="card-header">
                            <h4 class="card-title mb-1">
                                <i class="fa fa-folder-open mr-2"></i>PGN Library
                            </h4>
                            <p class="text-muted small mb-0">Browse and download chess PGN game archives and study files by level</p>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table unified-table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">#</th>
                                            <th style="width: 220px;">Level</th>
                                            <th>PGN Files</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($libraries as $index => $library)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $library->level }}
                                                </span>
                                            </td>
                                            <td>
                                                @if(count($library->files))
                                                    @foreach($library->files as $file)
                                                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2 bg-light">
                                                            <span>
                                                                <i class="fa fa-chess-knight text-primary mr-2"></i>
                                                                <strong class="text-dark">{{ $file['name'] }}</strong>
                                                            </span>

                                                            <div>
                                                                <a href="{{ $file['path'] }}"
                                                                   target="_blank"
                                                                   class="btn btn-action action-view mr-1"
                                                                   title="View PGN">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>

                                                                <a href="{{ $file['path'] }}"
                                                                   download
                                                                   class="btn btn-unified-add btn-sm px-2 py-1"
                                                                   title="Download PGN">
                                                                    <i class="fa fa-download mr-1"></i> Download
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted small">No PGN files found for this level</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">
                                                No PGN Library Available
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

        <x-admin-footer />
    </div>
</div>
</body>