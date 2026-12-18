@extends('admin.layouts.app')

@section('title', 'Job Roles')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Job Roles',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Roles']
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Job Role List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Job Category</th>
                                    <th>Job Role</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($jobRoles as $key => $jobRole)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            {{ $jobRole->category->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            <strong>{{ $jobRole->name }}</strong>
                                        </td>

                                        <td>
                                            @if($jobRole->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            <a href="{{ route('job-portal.job-roles.index', ['edit' => $jobRole->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('job-portal.job-roles.toggle-status', $jobRole->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $jobRole->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $jobRole->status ? 'Inactive' : 'Active' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('job-portal.job-roles.destroy', $jobRole->id) }}"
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
                                        <td colspan="6"
                                            class="text-center text-muted py-4">
                                            No job roles found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editJobRole) ? 'Update Job Role' : 'Add Job Role' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editJobRole)
                              ? route('job-portal.job-roles.update', $editJobRole->id)
                              : route('job-portal.job-roles.store') }}">

                        @csrf

                        @if(isset($editJobRole))
                            @method('PUT')
                        @endif

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Job Category <span class="text-danger">*</span>
                            </label>

                            <select name="job_category_id"
                                    class="form-control @error('job_category_id') is-invalid @enderror">

                                <option value="">Select Job Category</option>

                                @foreach($jobCategories as $jobCategory)

                                    <option value="{{ $jobCategory->id }}"
                                        {{ old('job_category_id', $editJobRole->job_category_id ?? '') == $jobCategory->id ? 'selected' : '' }}>

                                        {{ $jobCategory->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('job_category_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Job Role Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $editJobRole->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Front Office Manager">

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Status <span class="text-danger">*</span>
                            </label>

                            @php
                                if (old('status') !== null) {
                                    $selectedStatus = old('status');
                                } elseif (isset($editJobRole)) {
                                    $selectedStatus = $editJobRole->status ? '1' : '0';
                                } else {
                                    $selectedStatus = '1';
                                }
                            @endphp

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror">

                                <option value="1" {{ $selectedStatus == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ $selectedStatus == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="d-flex gap-2">

                            @if(isset($editJobRole))

                                <a href="{{ route('job-portal.job-roles.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>

                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editJobRole) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">

                                {{ isset($editJobRole) ? 'Update Job Role' : 'Save Job Role' }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection