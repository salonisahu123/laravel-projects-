@extends('admin.layouts.app')

@section('title', 'Permissions')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Permissions',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Permissions']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Permission List</h4>

                        <a href="{{ route('permissions.create') }}"
                           class="btn btn-success">
                            <i class="fa fa-plus"></i>
                            Add Permission
                        </a>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped"
                               id="permissionTable">

                          <thead>
                            <tr>
                                <th width="80">#</th>
                                <th>Role Name</th>
                                <th>Role Category</th>
                                <th width="280">Actions</th>
                            </tr>
                        </thead>

                            <tbody>

                                @forelse($roles as $key => $role)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            {{ $role->name }}
                                        </td>

                                  <td>
                                    @if($role->roleCategory)

                                        @php
                                            $categoryClass = match ($role->roleCategory->slug) {
                                                'hotel-property' => 'bg-primary',
                                                'hotel-assets' => 'bg-warning text-dark',
                                                'human-talent' => 'bg-secondary',
                                                'vendor-services' => 'bg-info text-dark',
                                                default => 'bg-dark',
                                            };
                                        @endphp

                                        <span class="badge {{ $categoryClass }}">
                                            {{ $role->roleCategory->name }}
                                        </span>

                                    @else
                                        <span class="badge bg-dark">
                                            Global
                                        </span>
                                    @endif
                                </td>
                                        <td class="d-flex gap-2">

                                            {{-- View --}}
                                            <a href="{{ route('permissions.show', $role->id) }}"
                                               class="btn btn-secondary btn-sm">
                                                View
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('permissions.edit', $role->id) }}"
                                               class="btn btn-success btn-sm">
                                                Edit
                                            </a>

                                            {{-- Delete all role permissions --}}
                                        <form action="{{ route('permissions.destroy', $role->id) }}"
                                            method="POST"
                                            class="d-inline delete-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>

                                        </form>

                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-4">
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
    </div>

</div>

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
</script>

@endpush