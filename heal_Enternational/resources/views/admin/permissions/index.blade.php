@extends('admin.layouts.app')

@section('title', 'Permissions')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Permissions', 'view_all') ||
    PermissionHelper::hasPermission('Permissions', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Permissions',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Permissions']
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card">

                <div class="card-body">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Permission List
                        </h4>
                        
                        @if(PermissionHelper::hasPermission('Permissions', 'add'))
                        <a href="{{ route('admin.permissions.create') }}"
                           class="btn btn-success">

                            <i class="fa fa-plus"></i> Add Permission

                        </a>
                        @endif

                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped" id="permissionTable">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Role Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($roles as $key => $role)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>{{ ucfirst($role->role) }}</td>

                                        <td class="d-flex gap-2">

                                            {{-- VIEW --}}
                                            @if(
                                                PermissionHelper::hasPermission('Permissions', 'view_all') ||
                                                PermissionHelper::hasPermission('Permissions', 'view_own')
                                            )
                                            <a href="{{ route('admin.permissions.show', $role->id) }}"
                                               class="btn btn-info btn-sm">

                                                View

                                            </a>
                                            @endif

                                            {{-- EDIT --}}
                                            @if(PermissionHelper::hasPermission('Permissions', 'edit'))
                                            <a href="{{ route('admin.permissions.edit', $role->id) }}"
                                               class="btn btn-primary btn-sm">

                                                Edit

                                            </a>
                                            @endif

                                            {{-- DELETE (DELETE ALL PERMISSIONS OF ROLE) --}}
                                            @if(PermissionHelper::hasPermission('Permissions', 'delete'))
                                            <form action="{{ route('admin.permissions.delete', $role->id) }}"
                                                  method="POST"
                                                  class="d-inline delete-form">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-sm btn-danger delete-btn"
                                                        data-url="{{ route('admin.permissions.delete', $role->id) }}">

                                                    Delete

                                                </button>

                                            </form>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view permissions.
    </div>
</div>

@endif

@endsection

@push('scripts')

<script>
$(document).ready(function () {

    $('#permissionTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });

    // DELETE CONFIRM (NO JS CHANGE NEEDED ANYWHERE ELSE)
    $(document).on('click', '.delete-btn', function () {

        let form = $(this).closest('form');

        Swal.fire({
            title: "Are you sure?",
            text: "All permissions of this role will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit(); // Laravel DELETE
            }

        });

    });

});
</script>

@endpush