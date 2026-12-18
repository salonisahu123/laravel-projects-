@extends('admin.layouts.app')

@section('title', 'Roles')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Roles',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Roles']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: ROLE LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Role List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="60">#</th>
                                    <th>Role Name</th>
                                    <th>Module</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($roles as $key => $role)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $role->name }}</strong>
                                        </td>

                                      <td>
                                      @if($role->roleCategory)
                                        @php
                                            $categoryClass = match ($role->roleCategory->slug) {
                                                'hotel-property' => 'bg-primary',
                                                'hotel-assets' => 'bg-warning',
                                                'human-talent' => 'bg-secondary',
                                                'vendor-services' => 'bg-info',
                                                default => 'bg-dark',
                                            };
                                        @endphp

                                        <span class="badge {{ $categoryClass }}">
                                            {{ $role->roleCategory->name }}
                                        </span>
                                    @endif
                                    </td>

                                        <td>
                                            @if($role->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('roles.index', ['edit' => $role->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Active / Inactive --}}
                                            <form action="{{ route('roles.toggle-status', $role->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $role->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $role->status ? 'Inactive' : 'Active' }}
                                                </button>
                                            </form>

                                            {{-- Delete --}}
                                            <form action="{{ route('roles.destroy', $role->id) }}"
                                                  method="POST"
                                                  class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No roles found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT ROLE --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editRole) ? 'Update Role' : 'Add Role' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editRole)
                              ? route('roles.update', $editRole->id)
                              : route('roles.store') }}">

                        @csrf

                        @if(isset($editRole))
                            @method('PUT')
                        @endif

                        {{-- Role Category --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Select Role Category
                            </label>

                            <select name="role_category_id"
        class="form-control @error('role_category_id') is-invalid @enderror"
        >

                                <option value="">
                                    Select Role Category
                                </option>

                              @foreach($roleCategories as $roleCategory)
                                <option value="{{ $roleCategory->id }}"
                                    {{ old('role_category_id', $editRole->role_category_id ?? '') == $roleCategory->id ? 'selected' : '' }}>
                                    {{ $roleCategory->name }}
                                </option>
                              @endforeach
                            </select>

                            <small class="text-muted">
                                Select which portal this role belongs to.
                            </small>

                            @error('role_category_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Role Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Role Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Property Owner"
                                   value="{{ old('name', $editRole->name ?? '') }}"
                                   >

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    >

                                <option value="1"
                                    {{ old('status', $editRole->status ?? '1') == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0"
                                    {{ old('status', $editRole->status ?? '') === '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            @if(isset($editRole))
                                <a href="{{ route('roles.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>
                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editRole) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">
                                {{ isset($editRole) ? 'Update Role' : 'Save Role' }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection