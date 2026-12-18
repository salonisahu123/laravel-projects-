@extends('admin.layouts.app')

@section('title', 'Property Categories')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Categories',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Property Categories']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: PROPERTY CATEGORY LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Property Category List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Property Category Name</th>
                                    <th width="100">Status</th>
                                    <th width="180">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($propertyCategories as $key => $propertyCategory)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $propertyCategory->name }}</strong>
                                        </td>

                                        <td>
                                            @if($propertyCategory->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('property-categories.index', ['edit' => $propertyCategory->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('property-categories.destroy', $propertyCategory->id) }}"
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
                                            No property categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT PROPERTY CATEGORY --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editPropertyCategory) ? 'Update Property Category' : 'Add Property Category' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editPropertyCategory)
                              ? route('property-categories.update', $editPropertyCategory->id)
                              : route('property-categories.store') }}">

                        @csrf

                        @if(isset($editPropertyCategory))
                            @method('PUT')
                        @endif

                        {{-- Property Category Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Property Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $editPropertyCategory->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Resort"
                                   >

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Status
                            </label>

                            @php
                                if (old('status') !== null) {
                                    $selectedStatus = old('status');
                                } elseif (isset($editPropertyCategory)) {
                                    $selectedStatus = $editPropertyCategory->status ? '1' : '0';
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

                            @if(isset($editPropertyCategory))
                                <a href="{{ route('property-categories.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>
                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editPropertyCategory) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">
                                {{ isset($editPropertyCategory) ? 'Update Property Category' : 'Save Property Category' }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection