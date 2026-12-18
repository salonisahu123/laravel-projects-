@extends('admin.layouts.app')

@section('title', 'Asset Subcategories')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Subcategories',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Asset Subcategories']
    ]
])

<div class="content-wrapper">

    <div class="row">

        {{-- LEFT SIDE: LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="mb-0">
                        Asset Subcategory List
                    </h4>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#ffffff;">

                                <tr>
                                    <th width="70">#</th>
                                    <th>Category</th>
                                    <th>Subcategory Name</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($assetSubcategories as $key => $assetSubcategory)

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            {{ $assetSubcategory->category?->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $assetSubcategory->name }}
                                            </strong>
                                        </td>

                                        <td>

                                            @if($assetSubcategory->status)

                                                <span class="badge bg-success">
                                                    Active
                                                </span>

                                            @else

                                                <span class="badge bg-danger">
                                                    Inactive
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex flex-wrap gap-2">

                                                <a href="{{ route(
                                                    'asset-subcategories.index',
                                                    ['edit' => $assetSubcategory->id]
                                                ) }}"
                                                   class="btn btn-sm btn-primary">

                                                    Edit

                                                </a>

                                                <form action="{{ route(
                                                          'asset-subcategories.toggle-status',
                                                          $assetSubcategory->id
                                                      ) }}"
                                                      method="POST"
                                                      class="d-inline">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm {{ $assetSubcategory->status
                                                                ? 'btn-warning'
                                                                : 'btn-success' }}">

                                                        {{ $assetSubcategory->status
                                                            ? 'Inactive'
                                                            : 'Active' }}

                                                    </button>

                                                </form>

                                                <form action="{{ route(
                                                          'asset-subcategories.destroy',
                                                          $assetSubcategory->id
                                                      ) }}"
                                                      method="POST"
                                                      class="d-inline delete-form">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger">

                                                        Delete

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6"
                                            class="text-center text-muted py-4">

                                            No asset subcategories found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        {{ $editAssetSubcategory
                            ? 'Update Asset Subcategory'
                            : 'Add Asset Subcategory' }}

                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ $editAssetSubcategory
                              ? route(
                                  'asset-subcategories.update',
                                  $editAssetSubcategory->id
                              )
                              : route('asset-subcategories.store') }}"
                          novalidate>

                        @csrf

                        @if($editAssetSubcategory)
                            @method('PUT')
                        @endif

                        {{-- Asset Category --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Asset Category
                                <span class="text-danger">*</span>

                            </label>

                            <select name="asset_category_id"
                                    class="form-control @error('asset_category_id') is-invalid @enderror">

                                <option value="">
                                    Select Asset Category
                                </option>

                                @foreach($assetCategories as $assetCategory)

                                    <option value="{{ $assetCategory->id }}"
                                        {{ old(
                                            'asset_category_id',
                                            $editAssetSubcategory->asset_category_id ?? ''
                                        ) == $assetCategory->id ? 'selected' : '' }}>

                                        {{ $assetCategory->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('asset_category_id')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- Subcategory Name --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Subcategory Name
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old(
                                       'name',
                                       $editAssetSubcategory->name ?? ''
                                   ) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Hotel Furniture"
                                   maxlength="150">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Status
                                <span class="text-danger">*</span>

                            </label>

                            @php
                                $selectedStatus = old(
                                    'status',
                                    isset($editAssetSubcategory)
                                        ? (string) (int) $editAssetSubcategory->status
                                        : '1'
                                );
                            @endphp

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror">

                                <option value="1"
                                    {{ $selectedStatus === '1' ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option value="0"
                                    {{ $selectedStatus === '0' ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                            @error('status')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <div class="d-flex gap-2">

                            @if($editAssetSubcategory)

                                <a href="{{ route('asset-subcategories.index') }}"
                                   class="btn btn-light border w-50">

                                    Cancel

                                </a>

                            @endif

                            <button type="submit"
                                    class="btn text-white {{ $editAssetSubcategory
                                        ? 'w-50'
                                        : 'w-100' }}"
                                    style="background:#1a3d26;">

                                {{ $editAssetSubcategory
                                    ? 'Update Asset Subcategory'
                                    : 'Save Asset Subcategory' }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

