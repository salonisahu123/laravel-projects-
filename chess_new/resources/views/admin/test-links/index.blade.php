<!DOCTYPE html>
<html lang="en">
<x-admin-header />
<x-admin-sidebar />

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card main-card">
                        <div class="card-header">
                            <h4 class="card-title mb-1">
                                <i class="fa fa-link mr-2"></i>Test Link Management
                            </h4>
                            <p class="text-muted small mb-0">Upload and manage level wise test links.</p>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="filter-container mb-4">
                                <h5 class="font-weight-bold text-dark mb-3">
                                    <i class="fa fa-plus-circle text-success mr-1"></i> Add Test Link
                                </h5>
                                <form action="{{ route('admin.test-links.store') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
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
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small">Test Title <span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" placeholder="e.g., Week 1 Evaluation Test" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small">Test Link (URL) <span class="text-danger">*</span></label>
                                                <input type="url" name="link" class="form-control" placeholder="https://example.com/test" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-unified-add">
                                            <i class="fa fa-plus-circle mr-1"></i> Save Test Link
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4">
                                <h5 class="font-weight-bold text-dark mb-3">Existing Test Links</h5>
                                <div class="table-responsive">
                                    <table class="table unified-table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Level</th>
                                                <th>Title</th>
                                                <th>Link</th>
                                                <th style="width: 120px; text-align: center;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($testLinks as $index => $test)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td><span class="badge badge-info px-2 py-1">{{ $test->level }}</span></td>
                                                    <td><strong class="text-dark">{{ $test->title }}</strong></td>
                                                    <td>
                                                        <a href="{{ $test->test_link }}" target="_blank" class="text-primary font-weight-bold text-decoration-none">
                                                            <i class="fa fa-external-link-alt mr-1"></i> {{ Str::limit($test->test_link, 45) }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                                            <a href="{{ $test->test_link }}" target="_blank" class="btn btn-action action-view" title="Open Test Link">
                                                                <i class="fa fa-external-link-alt"></i>
                                                            </a>
                                                            <form action="{{ route('admin.test-links.destroy', $test->id) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-action action-delete" title="Delete Test Link" onclick="return confirm('Are you sure you want to delete this test link?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center text-muted py-4">No test links added.</td></tr>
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
    </div>
    <x-admin-footer />
</div>
</html>
