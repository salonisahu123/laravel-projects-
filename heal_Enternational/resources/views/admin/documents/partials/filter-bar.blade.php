<div class="card shadow-sm border-0 mb-3">

    <div class="card-body">

        <form method="GET" action="{{ $projectId ? route('admin.documents.project', $projectId) : route('admin.documents.index') }}" id="documentFilterForm">

            <div class="row">

                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">Search Document</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search document name"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" id="categoryFilter" class="form-control">
                        <option value="">All Categories</option>

                        @foreach($allCategories as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_',' ', $category)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" id="statusFilter" class="form-control">
                        <option value="">All Status</option>
                        <option value="not_uploaded" {{ request('status') == 'not_uploaded' ? 'selected' : '' }}>Not Uploaded</option>
                        <option value="uploaded" {{ request('status') == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="not_required" {{ request('status') == 'not_required' ? 'selected' : '' }}>Not Required</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2 d-flex align-items-end">
                    <a href="{{ $projectId ? route('admin.documents.project', $projectId) : route('admin.documents.index') }}"
                       class="btn btn-dark w-100"
                       style="height:38px; line-height:24px;">
                        Reset Filters
                    </a>
                </div>

            </div>

        </form>

    </div>

</div>

@push('scripts')
<script>
$(document).ready(function () {

    $('#categoryFilter, #statusFilter').on('change', function () {
        $('#documentFilterForm').submit();
    });

    let typingTimer;
    $('input[name="search"]').on('keyup', function () {
        clearTimeout(typingTimer);

        typingTimer = setTimeout(function () {
            $('#documentFilterForm').submit();
        }, 600);
    });

});
</script>
@endpush