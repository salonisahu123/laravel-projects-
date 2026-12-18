@extends('admin.layouts.app')

@section('title', 'Staff Management')

@php
use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Staff Management', 'view_all') ||
    PermissionHelper::hasPermission('Staff Management', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Staff Management',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Staff']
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
                            Staff List
                        </h4>
                    
                      @if(PermissionHelper::hasPermission('Staff Management', 'add'))  
                        <a href="{{ route('admin.staff.create') }}" class="btn btn-success">
                            <i class="fa fa-plus"></i> Add Staff
                        </a>
                     @endif
                     
                     

                    </div>
                    
        <form method="GET" action="{{ route('admin.staff.index') }}" id="staffFilterForm">
      <div class="row mb-3 align-items-center">

        {{-- Role --}}
        <div class="col-md-3">
            <select name="role" id="roleFilter" class="form-control">
                <option value="">All Roles</option>

                @foreach($roles as $role)
                    <option value="{{ $role->id }}"
                        {{ request('role') == $role->id ? 'selected' : '' }}>
                        {{ $role->role }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div class="col-md-3">
            <select name="status" id="statusFilter" class="form-control">
                <option value="">All Status</option>

                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        {{-- Reset --}}
        <div class="col-md-3">
            <a href="{{ route('admin.staff.index') }}"
               class="btn btn-dark w-100"
               style="height:38px; line-height:26px;">
                Reset
            </a>
        </div>

    </div>
        </form>

                    {{-- TABLE --}}
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped" id="staffTable">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($staff as $key => $user)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>


                                        {{-- IMAGE --}}
                                        <td>
                                            @if($user->image)
                                                <img src="{{ asset($user->image) }}"
                                                    alt="image"
                                                    style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                            @else
                                                <img src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
                                                     alt="default user"
                                                     style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                            @endif
                                        </td>

                                        <td>{{ $user->name }}</td>
                                             <td>{{ $user->email }}</td>

                                        <td>{{ $user->mobile }}</td>

                                   

                                        {{-- ROLE --}}
                                        <td>
                                            {{ $user->role->role ?? '-' }}
                                        </td>
                                        
                                        {{-- STATUS --}}
                                        <td>
                                            @if($user->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                        {{ $user->last_login_at
                                            ? $user->last_login_at->format('d M Y h:i A')
                                            : '-' }}
                                    </td>
                                    
                                    <td>
                                            {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                        </td>


                                        {{-- ACTIONS --}}
                                        <td class="d-flex gap-2">

                                            {{-- VIEW --}}
                                            @if(
                                                    PermissionHelper::hasPermission('Staff Management', 'view_all') ||
                                                    PermissionHelper::hasPermission('Staff Management', 'view_own')
                                            )
                                            <a href="{{ route('admin.staff.show', $user->id) }}"
                                               class="btn btn-info btn-sm">
                                                View
                                            </a>
                                            @endif

                                            {{-- EDIT --}}
                                            @if(PermissionHelper::hasPermission('Staff Management', 'edit'))
                                            <a href="{{ route('admin.staff.edit', $user->id) }}"
                                               class="btn btn-primary btn-sm">
                                                Edit
                                            </a>
                                            @endif
                                            
                                            @if(PermissionHelper::hasPermission('Staff Management', 'change_status'))

                                            <form action="{{ route('admin.staff.toggleStatus', $user->id) }}"
                                                  method="POST"
                                                  class="status-form">
                                            
                                                @csrf
                                            
                                                @if($user->is_active)

                                                        <button type="button"
                                                                class="btn btn-warning btn-sm status-btn">
                                                            Inactive
                                                        </button>

                                                    @else

                                                        <button type="button"
                                                                class="btn btn-success btn-sm status-btn">
                                                            Active
                                                        </button>

                                                    @endif
                                            
                                            </form>
                                            
                                            @endif

                                            {{-- DELETE --}}
                                            @if(PermissionHelper::hasPermission('Staff Management', 'delete'))
                                            <form action="{{ route('admin.staff.delete', $user->id) }}"
                                                  method="POST"
                                                  class="delete-form">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm delete-btn">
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
        <h5><i class="fa fa-ban"></i> Access Denied</h5>
        You do not have permission to view staff management.
    </div>
</div>

@endif

@endsection

@push('scripts')



<script>
    
    $('#roleFilter, #statusFilter').on('change', function () {
    $('#staffFilterForm').submit();
});
    
    $(document).on('click', '.status-btn', function () {

    let form = $(this).closest('form');

    Swal.fire({
        title: "Change Status?",
        text: "Staff status will be updated.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "Cancel"
    }).then((result) => {

        if (result.isConfirmed) {
            form.submit();
        }

    });

});

$(document).ready(function () {

    $('#staffTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });

    // DELETE CONFIRM
    $(document).on('click', '.delete-btn', function () {

        let form = $(this).closest('form');

        Swal.fire({
            title: "Are you sure?",
            text: "This staff will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});
</script>

@endpush