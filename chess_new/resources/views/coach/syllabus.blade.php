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
                                <i class="fa fa-book-reader mr-2"></i>Syllabus Library
                            </h4>
                            <p class="text-muted small mb-0">View syllabus documents and curriculum guides uploaded by the administrator</p>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table unified-table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">#</th>
                                            <th style="width: 300px;">Level</th>
                                            <th>Syllabus PDF</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($syllabuses as $index => $syllabus)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $syllabus->level }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ asset('assets/syllabus/'.$syllabus->pdf) }}#toolbar=0"
                                                   target="_blank"
                                                   class="text-danger font-weight-bold text-decoration-none">
                                                    <i class="fa fa-file-pdf mr-1"></i> View Curriculum PDF
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">
                                                No syllabus uploaded yet.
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