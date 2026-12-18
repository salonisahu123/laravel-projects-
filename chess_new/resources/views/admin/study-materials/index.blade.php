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
                                <i class="fa fa-book mr-2"></i>Study Material (Puzzles & Solutions)
                            </h4>
                            <p class="text-muted small mb-0">Upload puzzles and solutions topic-wise for teaching.</p>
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
                                    <i class="fa fa-plus-circle text-success mr-1"></i> Add Study Material
                                </h5>
                                <form action="{{ route('admin.study-materials.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3">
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
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small">Topic / Chapter <span class="text-danger">*</span></label>
                                                <input type="text" name="topic" class="form-control" placeholder="e.g., Opening Traps" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small">Puzzle PDF (Optional)</label>
                                                <input type="file" name="puzzle_file" class="form-control" style="height: auto; padding: 5px;" accept=".jpg,.jpeg,.png,.pdf">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small">Solution PDF (Optional)</label>
                                                <input type="file" name="solution_file" class="form-control" style="height: auto; padding: 5px;" accept=".jpg,.jpeg,.png,.pdf">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <div class="form-group mb-2">
                                                <label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center">
                                                    <span><i class="fa fa-users text-primary mr-1"></i> Unlock for Batches (Optional):</span>
                                                    <span class="small font-weight-normal text-muted">
                                                        <a href="javascript:void(0);" onclick="toggleCheckboxes('new_batch_cb', true)" class="mr-2 text-primary font-weight-bold">Select All</a>
                                                        <a href="javascript:void(0);" onclick="toggleCheckboxes('new_batch_cb', false)" class="text-danger font-weight-bold">Deselect All</a>
                                                    </span>
                                                </label>
                                                <div class="border rounded p-3 bg-white" style="max-height: 140px; overflow-y: auto;">
                                                    <div class="row">
                                                        @forelse($batches as $b)
                                                            <div class="col-md-3 col-sm-6 mb-2">
                                                                <div class="form-check">
                                                                    <label class="form-check-label text-dark" style="cursor: pointer;">
                                                                        <input class="form-check-input new_batch_cb" type="checkbox" name="batch_ids[]" value="{{ $b->id }}">
                                                                        {{ $b->batch_name }}
                                                                        <span class="form-check-sign"><span class="check"></span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div class="col-12 text-muted small">No batches found.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">You can also manage or update batch access anytime from the table below.</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-unified-add">
                                            <i class="fa fa-upload mr-1"></i> Upload Material
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4">
                                <h5 class="font-weight-bold text-dark mb-3">Existing Study Materials</h5>
                                <div class="table-responsive">
                                    <table class="table unified-table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Level</th>
                                                <th>Topic</th>
                                                <th style="text-align: center;">Puzzle</th>
                                                <th style="text-align: center;">Solution</th>
                                                <th>Batch Access (Unlock Status)</th>
                                                <th style="width: 100px; text-align: center;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($materials as $index => $mat)
                                                @php
                                                    $unlockedBatches = $mat->batches;
                                                    $count = $unlockedBatches->count();
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td><span class="badge badge-info px-2 py-1">{{ $mat->level }}</span></td>
                                                    <td><strong class="text-dark">{{ $mat->topic }}</strong></td>
                                                    <td style="text-align: center;">
                                                        @if($mat->puzzle_file)
                                                            <a href="{{ asset('assets/study_materials/'.$mat->puzzle_file) }}" target="_blank" class="btn btn-action action-view" title="View Puzzle">
                                                                <i class="fa fa-file-pdf"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted small">-</span>
                                                        @endif
                                                    </td>
                                                    <td style="text-align: center;">
                                                        @if($mat->solution_file)
                                                            <a href="{{ asset('assets/study_materials/'.$mat->solution_file) }}" target="_blank" class="btn btn-action action-view" title="View Solution">
                                                                <i class="fa fa-check-circle"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted small">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
                                                            <div>
                                                                @if($count === 0)
                                                                    <span class="badge badge-inactive px-2 py-1"><i class="fa fa-lock mr-1"></i> All Batches Locked</span>
                                                                @else
                                                                    <span class="badge badge-active px-2 py-1" title="{{ $unlockedBatches->pluck('batch_name')->join(', ') }}">
                                                                        <i class="fa fa-unlock mr-1"></i> Unlocked for {{ $count }} {{ Str::plural('Batch', $count) }}
                                                                    </span>
                                                                    <div class="text-muted small mt-1" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $unlockedBatches->pluck('batch_name')->join(', ') }}">
                                                                        {{ $unlockedBatches->pluck('batch_name')->join(', ') }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#manageBatchesModal{{ $mat->id }}">
                                                                <i class="fa fa-unlock-alt mr-1"></i> Manage
                                                            </button>
                                                        </div>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <form action="{{ route('admin.study-materials.destroy', $mat->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-action action-delete" title="Delete Material" onclick="return confirm('Delete this material?')">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="7" class="text-center text-muted py-4">No study materials added.</td></tr>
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
</div>

@foreach($materials as $mat)
    <div class="modal fade" id="manageBatchesModal{{ $mat->id }}" tabindex="-1" role="dialog" aria-labelledby="manageBatchesModalLabel{{ $mat->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.study-materials.update-batches', $mat->id) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-light">
                        <h5 class="modal-title font-weight-bold text-dark" id="manageBatchesModalLabel{{ $mat->id }}">
                            <i class="fa fa-unlock-alt text-primary mr-1"></i> Unlock for Batches: {{ $mat->topic }}
                            <span class="badge badge-info ml-2 font-weight-normal">{{ $mat->level }}</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <p class="text-muted mb-1 small">
                                Check the batches that are unlocked to view and access this study material.
                            </p>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" onclick="toggleCheckboxes('batch_modal_cb_{{ $mat->id }}', true)">
                                    <i class="fa fa-check-square-o"></i> Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 ml-1" onclick="toggleCheckboxes('batch_modal_cb_{{ $mat->id }}', false)">
                                    <i class="fa fa-square-o"></i> Deselect All
                                </button>
                            </div>
                        </div>

                        @php
                            $assignedBatchIds = $mat->batches->pluck('id')->toArray();
                        @endphp

                        <div class="border rounded p-3 bg-light" style="max-height: 320px; overflow-y: auto;">
                            <div class="row">
                                @forelse($batches as $b)
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <label class="form-check-label text-dark" style="cursor: pointer;">
                                                <input class="form-check-input batch_modal_cb_{{ $mat->id }}" type="checkbox" name="batch_ids[]" value="{{ $b->id }}" {{ in_array($b->id, $assignedBatchIds) ? 'checked' : '' }}>
                                                {{ $b->batch_name }}
                                                <span class="form-check-sign"><span class="check"></span></span>
                                            </label>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-muted text-center py-3">No batches available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save mr-1"></i> Save Batch Access</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<x-admin-footer />

<script>
function toggleCheckboxes(className, check) {
    var checkboxes = document.querySelectorAll('.' + className);
    checkboxes.forEach(function(cb) {
        cb.checked = check;
    });
}
</script>
</html>
