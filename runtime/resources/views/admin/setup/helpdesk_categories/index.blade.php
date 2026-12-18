@extends('layouts.master')

@section('title')
Helpdesk Categories
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">

<style>
.btn-soft-primary {
    background-color: #E1EFFE;
    color: #1A56DB;
    border: none;
}
.btn-soft-primary:hover {
    background-color: #C3DDFD;
    color: #1A56DB;
}
.btn-soft-danger {
    background-color: #fbe6ec;
    color: #de4463;
    border: none;
}
.btn-soft-danger:hover {
    background-color: #f7ced8;
    color: #de4463;
}
.btn-primary-custom {
    background-color: #1A56DB;
    border-color: #1A56DB;
    color: white;
}
.btn-primary-custom:hover {
    background-color: #1e4baf;
    border-color: #1e4baf;
    color: white;
}
</style>

@endsection

@section('content')

<div class="helpdesk-header">
    <div class="breadcrumb-section">
        <span>Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Master Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Helpdesk Categories</span>
    </div>

    <div class="header-content mb-4">
        <div class="header-left">
            <h4>Helpdesk Categories</h4>
            <p class="text-muted mb-0">Define and manage the types of support requests</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <!-- Helpdesk Categories Full Width Column -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-dark fs-16">Helpdesk Categories</h5>
            <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="ri-add-line"></i> Add New
            </button>
        </div>
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 border-bottom-0 text-muted fs-12 fw-semibold">CATEGORY NAME</th>
                                <th class="px-4 py-3 border-bottom-0 text-muted fs-12 fw-semibold">PRIMARY APPROVER</th>
                                <th class="px-4 py-3 border-bottom-0 text-muted fs-12 fw-semibold">BACKUP APPROVER</th>
                                <th class="px-4 py-3 border-bottom-0 text-muted fs-12 fw-semibold">STATUS</th>
                                <th class="px-4 py-3 border-bottom-0 text-end text-muted fs-12 fw-semibold">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td class="px-4 py-3 text-dark fw-medium">{{ $category->category_name }}</td>
                                <td class="px-4 py-3 text-muted">{{ $category->primary_approver ?? 'Not Defined' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $category->backup_approver ?? 'Not Defined' }}</td>
                                <td class="px-4 py-3">
                                    @if($category->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <button class="btn btn-sm btn-soft-primary rounded-circle editCategoryBtn d-flex align-items-center justify-content-center" data-id="{{ $category->id }}" data-name="{{ $category->category_name }}" data-primary="{{ $category->primary_approver }}" data-backup="{{ $category->backup_approver }}" data-active="{{ $category->is_active }}" style="width: 32px; height: 32px; padding: 0;">
                                            <i class="ri-pencil-fill"></i>
                                        </button>
                                        <form action="{{ route('helpdesk-categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; padding: 0;" onclick="return confirm('Are you sure you want to delete this Category?')">
                                                <i class="ri-delete-bin-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No Categories Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->

<div class="modal fade" id="addCategoryModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="{{ route('helpdesk-categories.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add Category
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Category Name</label>
                        <div class="col-sm-8">
                            <input type="text" name="category_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Primary Approver</label>
                        <div class="col-sm-8">
                            <input type="text" name="primary_approver" class="form-control" placeholder="Type a few characters to search">
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Backup Approver</label>
                        <div class="col-sm-8">
                            <input type="text" name="backup_approver" class="form-control" placeholder="Type a few characters to search">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="col-sm-8">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1" checked id="add_active">
                                <label class="form-check-label text-dark fs-13" for="add_active">Set Active</label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-link text-muted text-decoration-none fw-medium" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Save</button>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- Edit Modal -->

<div class="modal fade" id="editCategoryModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="editForm"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Category
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Category Name</label>
                        <div class="col-sm-8">
                            <input type="text" id="edit_name" name="category_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Primary Approver</label>
                        <div class="col-sm-8">
                            <input type="text" id="edit_primary" name="primary_approver" class="form-control" placeholder="Type a few characters to search">
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-dark fs-13">Backup Approver</label>
                        <div class="col-sm-8">
                            <input type="text" id="edit_backup" name="backup_approver" class="form-control" placeholder="Type a few characters to search">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="col-sm-8">
                            <div class="form-check">
                                <input type="checkbox" id="edit_active" class="form-check-input" name="is_active" value="1">
                                <label class="form-check-label text-dark fs-13" for="edit_active">Set Active</label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-link text-muted text-decoration-none fw-medium" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Update</button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@section('script')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script>

$(document).ready(function () {

    $(document).on('click', '.editCategoryBtn', function() {

        $('#edit_name').val($(this).data('name'));
        $('#edit_primary').val($(this).data('primary'));
        $('#edit_backup').val($(this).data('backup'));

        $('#edit_active').prop(
            'checked',
            $(this).data('active') == 1
        );

        $('#editForm').attr(
            'action',
            "{{ url('business/setup/master/helpdesk-categories') }}/" + $(this).data('id')
        );

        $('#editCategoryModal').modal('show');

    });

});

</script>

@endsection