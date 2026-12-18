@extends('layouts.master')
@section('title') Roles @endsection
@section('content')

@component('components.breadcrumb')
    @slot('li_1') Roles @endslot
    @slot('title') Roles Management @endslot
@endcomponent

<style>
/* Modern Roles Styling */
.etiop-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    transition: all 0.25s ease;
}
.etiop-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 16px 20px;
}
.etiop-role-badge {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-action-icon {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
}

/* DataTables Custom Styling for ETIOP Theme */
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    padding: 6px 14px !important;
    font-size: 13px !important;
    outline: none !important;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #851425 !important;
    box-shadow: 0 0 0 3px rgba(133, 20, 37, 0.1) !important;
}
.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    padding: 5px 10px !important;
    font-size: 13px !important;
}
.page-item.active .page-link {
    background-color: #851425 !important;
    border-color: #851425 !important;
    color: #ffffff !important;
}
.page-link {
    color: #495057 !important;
    border-radius: 6px !important;
    margin: 0 2px !important;
    font-size: 13px !important;
}
.page-link:hover {
    background-color: rgba(133, 20, 37, 0.08) !important;
    color: #851425 !important;
}
</style>

<!-- TOP BANNER -->
<div class="row mb-3 pb-1">
    <div class="col-12">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fs-18 mb-1 fw-bold text-dark">
                    System Roles
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Configure staff roles, management designations, and operational authority groups.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge px-3 py-2 fs-12 rounded-3" style="background: rgba(133, 20, 37, 0.08); color: #851425; font-weight: 600;">
                    <i class="ri-shield-keyhole-line me-1"></i> {{ count($roles) }} Total Roles
                </span>
                <a href="{{ route('rolepermissions.index') }}" class="btn btn-sm btn-light border px-3 py-2 fs-12 rounded-3">
                    <i class="ri-shield-check-line me-1" style="color: #851425;"></i> Permissions Matrix
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Roles Section -->
    <div class="col-xl-7 col-lg-7 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-shield-keyhole-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Available Roles</h5>
                </div>
                <span class="badge bg-light text-secondary border px-2 py-1 fs-11 rounded-pill">
                    Live Roles
                </span>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="fixed-header" class="table align-middle table-hover mb-0" style="width:100%">
                        <thead class="table-light text-muted fs-11 text-uppercase" style="letter-spacing: 0.05em;">
                            <tr>
                                <th scope="col" class="ps-3 py-3" style="width: 50px;">S.No</th>
                                <th scope="col" class="py-3">Role Designation</th>
                                <th scope="col" class="py-3">Created Date</th>
                                @if((isset($permissions)) && (($permissions['role_edit'] == 2) || ($permissions['role_delete'] == 2)))
                                <th scope="col" class="py-3 pe-3 text-end" style="width: 90px;">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        @if((isset($permissions)) && (($permissions['role_viewall'] == 2) || ($permissions['role_viewown'] == 2)))
                        <tbody class="fs-13">
                            @foreach($roles as $key => $role)
                            <tr>
                                <td class="ps-3 fw-semibold text-muted">{{ $key + 1 }}</td>
                                <td>
                                    @php
                                        $roleLower = strtolower($role->role_name);
                                    @endphp
                                    @if(str_contains($roleLower, 'owner'))
                                        <span class="etiop-role-badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="ri-user-star-line"></i> {{ $role->role_name }}
                                        </span>
                                    @elseif(str_contains($roleLower, 'staff'))
                                        <span class="etiop-role-badge bg-primary-subtle text-primary border border-primary-subtle">
                                            <i class="ri-team-line"></i> {{ $role->role_name }}
                                        </span>
                                    @elseif(str_contains($roleLower, 'manager'))
                                        <span class="etiop-role-badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="ri-user-settings-line"></i> {{ $role->role_name }}
                                        </span>
                                    @else
                                        <span class="etiop-role-badge" style="background: rgba(133, 20, 37, 0.08); color: #851425; border: 1px solid rgba(133, 20, 37, 0.15);">
                                            <i class="ri-shield-user-line"></i> {{ $role->role_name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted fs-12">
                                    <i class="ri-calendar-event-line me-1 text-secondary"></i>
                                    {{ $role->created_at ? $role->created_at->format('M d, Y') : '-' }}
                                </td>
                                @if((isset($permissions)) && (($permissions['role_edit'] == 2) || ($permissions['role_delete'] == 2)))
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if((isset($permissions)) && ($permissions['role_edit'] == 2))
                                        <a href="{{ route('roles.edit', $role->id) }}" class="btn-action-icon bg-warning-subtle text-warning border border-warning-subtle" title="Edit Role">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        @endif
                                        @if((isset($permissions)) && ($permissions['role_delete'] == 2))
                                        <button type="button" class="btn-action-icon bg-danger-subtle text-danger border border-danger-subtle sa-warning" data-id="{{ $role->id }}" title="Delete Role">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                        <form id="delete-form-{{ $role->id }}" action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        @endif
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Role Section -->
    @if((isset($permissions)) && ($permissions['role_add'] == 2))
    <div class="col-xl-5 col-lg-5 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-add-circle-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Create New Role</h5>
                </div>
                <span class="badge px-2 py-1 text-white rounded-pill" style="background: #851425; font-size: 11px;">
                    Quick Create
                </span>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="role_name" class="form-label fw-semibold text-dark fs-13">
                            Role Name / Title <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-shield-user-line"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0" id="role_name" name="role_name" 
                                   placeholder="e.g. Area Manager, Store Supervisor" required autofocus>
                        </div>
                    </div>

                    <div class="p-3 mb-4 rounded-3" style="background: #f8fafc; border: 1px solid #edf2f7;">
                        <div class="d-flex align-items-start">
                            <i class="ri-information-line fs-18 me-2" style="color: #851425;"></i>
                            <p class="text-muted fs-12 mb-0">
                                Once created, assign granular permissions (view, edit, delete) to this role in the <strong>Role Permissions</strong> panel.
                            </p>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                style="background: #851425; font-weight: 500; border: none;">
                            <i class="ri-check-line me-1 fs-16"></i> Save Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('script')
<!-- ✅ DataTables CSS & JS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- ✅ SweetAlert & App JS -->
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ✅ Initialize DataTable with clean custom styling
    $('#fixed-header').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'asc']],
        language: {
            search: "",
            searchPlaceholder: "Search roles...",
            lengthMenu: "Show _MENU_ entries"
        }
    });

    // ✅ SweetAlert success popup
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#851425',
            confirmButtonText: 'OK'
        });
    @endif

    // ✅ SweetAlert delete confirmation
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function () {
            const roleId = this.getAttribute('data-id');

            Swal.fire({
                title: "Are you sure?",
                text: "Deleting this role might affect assigned staff members!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#851425',
                cancelButtonColor: '#7987a1',
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${roleId}`).submit();
                }
            });
        });
    });
});
</script>
@endsection
