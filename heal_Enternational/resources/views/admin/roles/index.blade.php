@extends('admin.layouts.app')

@section('title', 'Roles')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Roles', 'view_all') ||
    PermissionHelper::hasPermission('Roles', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Roles',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Roles']
    ]
])

<div class="row">

    {{-- LEFT SIDE: ROLE LIST --}}
    <div class="col-lg-6">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">
                <h4 class="mb-0">Role List</h4>
            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <thead style="background:#676846; color:#fff;">
                        <tr>
                            <th>#</th>
                            <th>Role</th>
                            <th>Slug</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($roles as $key => $role)

                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>{{ $role->role }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $role->slug }}
                                </span>
                            </td>
<td class="d-flex gap-2">

    {{-- EDIT --}}
    @if(PermissionHelper::hasPermission('Roles', 'edit'))
    <a href="{{ route('admin.roles.index', ['edit' => $role->id]) }}"
       class="btn btn-sm btn-primary"
       title="Edit Role">

        Edit

    </a>
    @endif

 {{-- DELETE --}}
 @if(PermissionHelper::hasPermission('Roles', 'delete'))
<form action="{{ route('admin.roles.delete', $role->id) }}"
      method="POST"
      class="d-inline delete-form">

    @csrf
    @method('DELETE')

    <button type="button"
            class="btn btn-sm btn-danger delete-btn"
            data-url="{{ route('admin.roles.delete', $role->id) }}"
            title="Delete Role">

        Delete

    </button>

</form>
@endif

</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- RIGHT SIDE: ADD / EDIT FORM --}}
    
    @if(
    PermissionHelper::hasPermission('Roles', 'add') ||
    PermissionHelper::hasPermission('Roles', 'edit')
    )
    <div class="col-lg-6">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">
                <h4 class="mb-0">
                    {{ isset($editRole) ? 'Update Role' : 'Add Role' }}
                </h4>
            </div>

            <div class="card-body">

                <form method="POST"
                    action="{{ isset($editRole)
                        ? route('admin.roles.update', $editRole->id)
                        : route('admin.roles.store') }}">

                    @csrf

                    @if(isset($editRole))
                        @method('PUT')
                    @endif

                    {{-- ROLE NAME --}}
                    <div class="mb-3">

                        <label>Role Name</label>

                        <input type="text"
                            name="role"
                            value="{{ old('role', $editRole->role ?? '') }}"
                            class="form-control"
                            placeholder="Enter role">

                            @error('role')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                    </div>

                    <button class="btn text-white w-100"
                        style="background:#53a92c;">

                        {{ isset($editRole) ? 'Update Role' : 'Save Role' }}

                    </button>

                </form>

            </div>

        </div>

    </div>
    @endif

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view roles.
    </div>
</div>

@endif

@endsection

