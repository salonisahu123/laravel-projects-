
<body class="">
<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        <link rel="stylesheet"
              href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

        <link rel="stylesheet"
              href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

@php
    $isAdmin = Auth::user()->user_type == 'admin';
    $permission = Auth::user()->staffDetail?->role?->permission;
@endphp
        <div class="content">

            <div class="row">

                <div class="col-md-12">

                    <div class="card main-card">

                        <div class="card-header d-flex justify-content-between align-items-center">

                            <div>
                                <h4 class="card-title mb-1">Roles Management</h4>
                                <p class="text-muted small mb-0">Manage system user roles and module permissions</p>
                            </div>
                            @if($isAdmin || $permission?->role_add == 1)

                            <button class="btn btn-unified-add"
                                    data-toggle="modal"
                                    data-target="#addRoleModal">
                                <i class="fa fa-plus-circle mr-1"></i> Add Role
                            </button>
                            @endif

                        </div>

                        <div class="card-body">

                            @if(session('success'))

                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>

                            @endif

                            <div class="table-responsive">

                                <table class="table unified-table table-hover"
                                       id="rolesTable">

                                    <thead>

                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Role Name</th>
                                        <th>Created At</th>
                            
                                        <th style="width: 150px; text-align: center;">
                                            Actions
                                        </th>
                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($roles as $role)

                                        <tr>

                                            <td>
                                                <span class="font-weight-bold text-dark">#{{ $role->id }}</span>
                                            </td>

                                            <td>
                                                <span class="badge badge-primary px-3 py-2" style="font-size: 13px; font-weight: 600;">
                                                    <i class="fa fa-shield-alt mr-1"></i> {{ $role->name }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $role->created_at ? $role->created_at->format('d M, Y') : '-' }}
                                            </td>

                                         

                                            <td style="text-align: center;">
                                                <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                                    @if($isAdmin || $permission?->role_edit == 1)
                                                    <button
                                                        class="btn btn-action action-edit editRoleBtn"
                                                        title="Edit Role"
                                                        data-id="{{ $role->id }}"
                                                        data-name="{{ $role->name }}">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    @endif
                                                    <a href="{{ route('roles.permissions.update',$role->id) }}" 
                                                       class="btn btn-action action-view"
                                                       title="Manage Permissions">
                                                        <i class="fa fa-key"></i>
                                                    </a>
                                                    @if($isAdmin || $permission?->role_delete == 1)

                                                    <form action="{{ route('roles.destroy',$role->id) }}"
                                                          method="POST"
                                                          class="d-inline">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            class="btn btn-action action-delete"
                                                            title="Delete Role"
                                                            onclick="return confirm('Delete this role?')">

                                                            <i class="fa fa-trash"></i>

                                                        </button>

                                                    </form>
                                                    @endif
                                                </div>
                                            </td>

                                        </tr>

                                    @endforeach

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


<!-- Add Role Modal -->

<div class="modal fade"
     id="addRoleModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="{{ route('roles.store') }}"
                  method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold text-dark">Add Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label class="font-weight-bold">Role Name <span class="text-danger">*</span></label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="e.g. Senior Coach, Manager"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save mr-1"></i> Save Role
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Edit Role Modal -->

<div class="modal fade"
     id="editRoleModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="editRoleForm"
                  method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold text-dark">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label class="font-weight-bold">Role Name <span class="text-danger">*</span></label>

                        <input type="text"
                               name="name"
                               id="editRoleName"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save mr-1"></i> Update Role
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>


<script>

$(document).ready(function(){

    $('#rolesTable').DataTable({

        pageLength:10,

        responsive:true,

        ordering:true,

        searching:true

    });

});


$(document).on('click','.editRoleBtn',function(){

    let id = $(this).data('id');
    let name = $(this).data('name');

    $('#editRoleName').val(name);

    $('#editRoleForm').attr(
        'action',
        '/roles/update/' + id
    );

    $('#editRoleModal').modal('show');

});

</script>

</body>

