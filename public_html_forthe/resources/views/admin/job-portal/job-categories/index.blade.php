@extends('admin.layouts.app')

@section('title', 'Job Categories')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Job Categories',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Categories']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: JOB CATEGORY LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Job Category List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Job Category Name</th>
                                    <th>Slug</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($jobCategories as $key => $jobCategory)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $jobCategory->name }}</strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $jobCategory->slug }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($jobCategory->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('job-portal.job-categories.index', ['edit' => $jobCategory->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Active / Inactive --}}
                                            <form action="{{ route('job-portal.job-categories.toggle-status', $jobCategory->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $jobCategory->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $jobCategory->status ? 'Inactive' : 'Active' }}
                                                </button>
                                            </form>

                                            {{-- Delete --}}
                                            <form action="{{ route('job-portal.job-categories.destroy', $jobCategory->id) }}"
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
                                            No job categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT JOB CATEGORY --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editJobCategory) ? 'Update Job Category' : 'Add Job Category' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editJobCategory)
                              ? route('job-portal.job-categories.update', $editJobCategory->id)
                              : route('job-portal.job-categories.store') }}">

                        @csrf

                        @if(isset($editJobCategory))
                            @method('PUT')
                        @endif

                        {{-- Job Category Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Job Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $editJobCategory->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Hotel Operations"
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

                            @php
                                if (old('status') !== null) {
                                    $selectedStatus = old('status');
                                } elseif (isset($editJobCategory)) {
                                    $selectedStatus = $editJobCategory->status ? '1' : '0';
                                } else {
                                    $selectedStatus = '1';
                                }
                            @endphp

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    >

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

                            @if(isset($editJobCategory))
                                <a href="{{ route('job-portal.job-categories.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>
                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editJobCategory) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">
                                {{ isset($editJobCategory) ? 'Update Job Category' : 'Save Job Category' }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection