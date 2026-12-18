@extends('admin.layouts.app')

@section('title', 'Asset Categories')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Categories',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Asset Categories']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: ASSET CATEGORY LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Asset Category List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Asset Category Name</th>
                                    <th width="100">Status</th>
                                    <th width="180">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assetCategories as $key => $assetCategory)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $assetCategory->name }}</strong>
                                        </td>

                                        <td>
                                            @if($assetCategory->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('asset-categories.index', ['edit' => $assetCategory->id]) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('asset-categories.destroy', $assetCategory->id) }}"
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
                                            No asset categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT ASSET CATEGORY --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        {{ isset($editAssetCategory) ? 'Update Asset Category' : 'Add Asset Category' }}
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ isset($editAssetCategory)
                              ? route('asset-categories.update', $editAssetCategory->id)
                              : route('asset-categories.store') }}">

                        @csrf

                        @if(isset($editAssetCategory))
                            @method('PUT')
                        @endif

                        {{-- Asset Category Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Asset Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $editAssetCategory->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Furniture"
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
                                } elseif (isset($editAssetCategory)) {
                                    $selectedStatus = $editAssetCategory->status ? '1' : '0';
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

                            @if(isset($editAssetCategory))
                                <a href="{{ route('asset-categories.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>
                            @endif

                            <button type="submit"
                                    class="btn text-white {{ isset($editAssetCategory) ? 'w-50' : 'w-100' }}"
                                    style="background:#1a3d26;">
                                {{ isset($editAssetCategory) ? 'Update Asset Category' : 'Save Asset Category' }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection