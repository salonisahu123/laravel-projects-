<body class="">
<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        @php
            $isAdmin = Auth::user()->user_type == 'admin';
            $iscoach = Auth::user()->user_type == 'coach';
            $permission = Auth::user()->staffDetail?->role?->permission;
        @endphp

        <div class="content">
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card">
                        <div class="card-header">
                            <h4 class="card-title mb-1">
                                <i class="fa fa-graduation-cap mr-2"></i>Syllabus Management
                            </h4>
                            <p class="text-muted small mb-0">Upload and manage level-wise curriculum and syllabus documents</p>
                        </div>

                        <div class="card-body">

                            @if($isAdmin || $permission?->assignment_add == 1)

                            <div class="filter-container mb-4">
                                <h5 class="font-weight-bold text-dark mb-3">
                                    <i class="fa fa-upload text-success mr-1"></i> Upload New Syllabus
                                </h5>
                                <form action="{{ route('syllabus.store') }}"
                                      method="POST"
                                      enctype="multipart/form-data">

                                    @csrf

                                    <div class="row align-items-end">

                                        <!-- Level -->
                                        <div class="form-group col-md-5 mb-2">
                                            <label class="font-weight-bold small">Level <span class="text-danger">*</span></label>

                                            <select name="level"
                                                    class="form-control"
                                                    required>

                                                <option value="">-- Select Level --</option>
                                                <option value="Novice">Novice</option>
                                                <option value="Beginner">Beginner</option>
                                                <option value="Advanced Beginner">Advanced Beginner</option>
                                                <option value="Intermediate">Intermediate</option>
                                                <option value="Advanced Intermediate">Advanced Intermediate</option>
                                                <option value="Advanced">Advanced</option>

                                            </select>
                                        </div>

                                        <!-- PDF -->

                                        <div class="form-group col-md-5 mb-2">
                                            <label class="font-weight-bold small" for="pdf">Syllabus PDF <span class="text-danger">*</span></label>

                                            <div class="custom-file">
                                                <input
                                                    type="file"
                                                    class="custom-file-input"
                                                    id="pdf"
                                                    name="pdf"
                                                    accept="application/pdf"
                                                    required>

                                                <label class="custom-file-label" for="pdf">
                                                    Choose PDF
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-2 mb-2">
                                            <button class="btn btn-unified-add w-100">
                                                <i class="fa fa-save mr-1"></i> Submit
                                            </button>
                                        </div>

                                    </div>

                                </form>
                            </div>

                            @endif


                            <div class="table-responsive mt-3">

                                <table class="table unified-table table-hover align-middle">

                                    <thead>

                                    <tr>

                                        <th style="width: 50px;">#</th>

                                        <th>Level</th>

                                        <th>Syllabus PDF</th>

                                        @if(
                                            $isAdmin ||
                                            $permission?->assignment_delete == 1
                                        )

                                            <th style="width: 100px; text-align: center;">Action</th>

                                        @endif

                                    </tr>

                                    </thead>

                                    <tbody>

                                    @forelse($syllabuses as $index => $syllabus)

                                        <tr>

                                            <td>{{ $index+1 }}</td>

                                            <td><span class="badge badge-info px-2 py-1 font-weight-bold">{{ $syllabus->level }}</span></td>

                                            <td>

                                                @if($syllabus->pdf)

                                                    <a href="{{ asset('assets/syllabus/'.$syllabus->pdf) }}"
                                                       target="_blank"
                                                       class="text-primary font-weight-bold text-decoration-none">

                                                        <i class="fa fa-file-pdf mr-1 text-danger"></i> View Document

                                                    </a>

                                                @else

                                                    <span class="text-muted small">—</span>

                                                @endif

                                            </td>

                                            @if(
                                                $isAdmin ||
                                                $permission?->assignment_delete == 1
                                            )

                                            <td style="text-align: center;">

                                                <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                                    @if($syllabus->pdf)
                                                    <a href="{{ asset('assets/syllabus/'.$syllabus->pdf) }}"
                                                       target="_blank"
                                                       class="btn btn-action action-view"
                                                       title="Open PDF">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif

                                                    <form action="{{ route('syllabus.destroy',$syllabus->id) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Delete this syllabus?')">

                                                        @csrf

                                                        @method('DELETE')

                                                        <button class="btn btn-action action-delete" title="Delete Syllabus">

                                                            <i class="fa fa-trash"></i>

                                                        </button>

                                                    </form>
                                                </div>

                                            </td>

                                            @endif

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="4"
                                                class="text-center text-muted py-4">

                                                No syllabus uploaded yet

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

<script>
document.getElementById('pdf').addEventListener('change', function () {
    let fileName = this.files[0]?.name || "Choose PDF";
    this.nextElementSibling.innerHTML = fileName;
});
</script>
</body>