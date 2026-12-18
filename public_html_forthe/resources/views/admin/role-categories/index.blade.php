@extends('admin.layouts.app')

@section('title', 'Role Categories')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Role Categories',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Role Categories']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: ROLE CATEGORY LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Role Category List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Role Category Name</th>
                                    <th>Slug</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($roleCategories as $key => $roleCategory)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $roleCategory->name }}</strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $roleCategory->slug }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($roleCategory->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('role-categories.index', ['edit' => $roleCategory->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Active / Inactive --}}
                                            <form action="{{ route('role-categories.toggle-status', $roleCategory->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $roleCategory->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $roleCategory->status ? 'Inactive' : 'Active' }}
                                                </button>
                                            </form>

                                            {{-- Delete --}}
                                            <form action="{{ route('role-categories.destroy', $roleCategory->id) }}"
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
                                        <td colspan="5" class="text-center text-muted py-4">
                                            No role categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT ROLE CATEGORY --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editRoleCategory) ? 'Update Role Category' : 'Add Role Category' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editRoleCategory)
                              ? route('role-categories.update', $editRoleCategory->id)
                              : route('role-categories.store') }}">

                        @csrf

                        @if(isset($editRoleCategory))
                            @method('PUT')
                        @endif

                        {{-- Role Category Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Role Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $editRoleCategory->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Hotel Property"
                                   required>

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
                                    required>

                                <option value="1"
                                    {{ old('status', $editRoleCategory->status ?? '1') == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0"
                                    {{ old('status', $editRoleCategory->status ?? '') === '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">

                            @if(isset($editRoleCategory))
                                <a href="{{ route('role-categories.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>
                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editRoleCategory) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">
                                {{ isset($editRoleCategory) ? 'Update Role Category' : 'Save Role Category' }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection