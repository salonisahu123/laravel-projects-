@extends('admin.layouts.app')

@section('title', 'Asset Types')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Types',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Asset Types']
    ]
])

<div class="content-wrapper">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    <div class="row">

        {{-- LEFT SIDE: ASSET TYPE LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        Asset Type List
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#ffffff;">

                                <tr>
                                    <th width="70">#</th>
                                    <th>Asset Type Name</th>
                                    <th>Slug</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($assetTypes as $key => $assetType)

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $assetType->name }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $assetType->slug }}
                                            </span>
                                        </td>

                                        <td>

                                            @if($assetType->status)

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
                                                    'asset-types.index',
                                                    ['edit' => $assetType->id]
                                                ) }}"
                                                   class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>

                                                <form action="{{ route(
                                                          'asset-types.toggle-status',
                                                          $assetType->id
                                                      ) }}"
                                                      method="POST"
                                                      class="d-inline">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm {{ $assetType->status
                                                                ? 'btn-warning'
                                                                : 'btn-success' }}">

                                                        {{ $assetType->status
                                                            ? 'Inactive'
                                                            : 'Active' }}

                                                    </button>

                                                </form>

                                                <form action="{{ route(
                                                          'asset-types.destroy',
                                                          $assetType->id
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

                                        <td colspan="5"
                                            class="text-center text-muted py-4">
                                            No asset types found.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT ASSET TYPE --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        {{ $editAssetType
                            ? 'Update Asset Type'
                            : 'Add Asset Type' }}

                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ $editAssetType
                              ? route(
                                  'asset-types.update',
                                  $editAssetType->id
                              )
                              : route('asset-types.store') }}"
                          novalidate>

                        @csrf

                        @if($editAssetType)
                            @method('PUT')
                        @endif

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Asset Type Name
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old(
                                       'name',
                                       $editAssetType->name ?? ''
                                   ) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Furniture"
                                   maxlength="100">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Status
                                <span class="text-danger">*</span>

                            </label>

                            @php
                                $selectedStatus = old(
                                    'status',
                                    isset($editAssetType)
                                        ? (string) (int) $editAssetType->status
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

                            @if($editAssetType)

                                <a href="{{ route('asset-types.index') }}"
                                   class="btn btn-light border w-50">
                                    Cancel
                                </a>

                            @endif

                            <button type="submit"
                                    class="btn text-white {{ $editAssetType
                                        ? 'w-50'
                                        : 'w-100' }}"
                                    style="background:#1a3d26;">

                                {{ $editAssetType
                                    ? 'Update Asset Type'
                                    : 'Save Asset Type' }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection