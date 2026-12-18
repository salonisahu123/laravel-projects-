@extends('layouts.master')
@section('title') Role Permissions @endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Roles & Access @endslot
    @slot('title') Role Permissions Settings @endslot
@endcomponent

<style>
/* Modern Roles & Permissions Styling */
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
    font-size: 12.5px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    letter-spacing: 0.2px;
}
.btn-action-icon {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.2s ease;
    text-decoration: none;
    border: 1px solid transparent;
}
.btn-action-icon:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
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
                    Role Permissions & Access Control
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Configure granular privileges, module access limits, and security operations for each role.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('roles.index') }}" class="btn btn-sm btn-light border px-3 py-2 fs-12 rounded-3">
                    <i class="ri-shield-user-line me-1" style="color: #851425;"></i> System Roles
                </a>
                @if((isset($permissions)) && ($permissions['rolepermission_add'] == 2))
                <a href="{{ route('rolepermissions.create') }}" class="btn btn-sm text-white px-3 py-2 fs-12 rounded-3 shadow-sm d-inline-flex align-items-center" 
                   style="background: #851425; font-weight: 500; border: none;">
                    <i class="ri-add-line me-1 fs-15"></i> Add Permission Rule
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Role Permissions Section -->
    <div class="col-xl-12">
        <div class="card etiop-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-shield-keyhole-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Active Role Permission Sets</h5>
                </div>
                <span class="badge px-3 py-1 rounded-pill" style="background: rgba(133, 20, 37, 0.08); color: #851425; font-weight: 600; font-size: 11.5px;">
                    <i class="ri-lock-password-line me-1"></i> {{ count($rolePermissions) }} Defined Rules
                </span>
            </div><!-- end card header -->

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="fixed-header" class="table align-middle table-hover mb-0" style="width:100%">
                        <thead class="table-light text-muted fs-11 text-uppercase" style="letter-spacing: 0.05em;">
                            <tr>
                                <th scope="col" class="ps-3 py-3" style="width: 70px;">S.No</th>
                                <th scope="col" class="py-3">Role Designation</th>
                                <th scope="col" class="py-3">Last Updated</th>
                                @if((isset($permissions)) && (($permissions['rolepermission_edit'] == 2) || ($permissions['rolepermission_delete'] == 2)))
                                <th scope="col" class="py-3 pe-3 text-end" style="width: 140px;">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        @if((isset($permissions)) && (($permissions['rolepermission_viewall'] == 2) || ($permissions['rolepermission_viewown'] == 2)))
                        <tbody class="fs-13">
                            @foreach($rolePermissions as $key => $rolePermission)
                                <tr>
                                    <td class="ps-3 fw-semibold text-muted">#{{ $key + 1 }}</td>
                                    <td>
                                        @php
                                            $rName = strtolower($rolePermission->role_name);
                                        @endphp
                                        @if(str_contains($rName, 'owner'))
                                            <span class="etiop-role-badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="ri-user-star-line"></i> {{ $rolePermission->role_name }}
                                            </span>
                                        @elseif(str_contains($rName, 'staff'))
                                            <span class="etiop-role-badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <i class="ri-team-line"></i> {{ $rolePermission->role_name }}
                                            </span>
                                        @elseif(str_contains($rName, 'manager'))
                                            <span class="etiop-role-badge bg-info-subtle text-info border border-info-subtle">
                                                <i class="ri-user-settings-line"></i> {{ $rolePermission->role_name }}
                                            </span>
                                        @else
                                            <span class="etiop-role-badge" style="background: rgba(133, 20, 37, 0.08); color: #851425; border: 1px solid rgba(133, 20, 37, 0.15);">
                                                <i class="ri-shield-check-line"></i> {{ $rolePermission->role_name }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-muted fs-12">
                                        <i class="ri-calendar-event-line me-1 text-secondary"></i>
                                        {{ $rolePermission->updated_at ? $rolePermission->updated_at->format('M d, Y') : '-' }}
                                    </td>
                                    @if((isset($permissions)) && (($permissions['rolepermission_edit'] == 2) || ($permissions['rolepermission_delete'] == 2)))
                                    <td class="pe-3 text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('rolepermissions.show', $rolePermission->id) }}" 
                                               class="btn-action-icon bg-info-subtle text-info border border-info-subtle" 
                                               title="View Permissions">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            @if((isset($permissions)) && ($permissions['rolepermission_edit'] == 2))
                                            <a href="{{ route('rolepermissions.edit', $rolePermission->id) }}" 
                                               class="btn-action-icon bg-warning-subtle text-warning border border-warning-subtle" 
                                               title="Edit Permissions">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                            @endif
                                            @if((isset($permissions)) && ($permissions['rolepermission_delete'] == 2))
                                            <button type="button" 
                                                    class="btn-action-icon bg-danger-subtle text-danger border border-danger-subtle sa-warning" 
                                                    data-id="{{ $rolePermission->id }}" 
                                                    title="Delete Permissions">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                            <form id="delete-form-{{ $rolePermission->id }}" action="{{ route('rolepermissions.destroy', $rolePermission->id) }}" method="POST" style="display: none;">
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
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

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
    // ✅ Initialize DataTable
    $('#fixed-header').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search role permissions..."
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
            const rolePermissionId = this.getAttribute('data-id');

            Swal.fire({
                title: "Are you sure?",
                text: "This will remove all configured permissions for this role!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#851425",
                cancelButtonColor: "#74788d",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${rolePermissionId}`).submit();
                }
            });
        });
    });
});
</script>
@endsection
