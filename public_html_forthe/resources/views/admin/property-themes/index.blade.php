@extends('admin.layouts.app')

@section('title', 'Property Themes')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Themes',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Property Themes']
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

        {{-- LEFT SIDE: PROPERTY THEME LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        Property Theme List
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#ffffff;">

                                <tr>
                                    <th width="70">#</th>
                                    <th>Theme Name</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($propertyThemes as $key => $propertyTheme)

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $propertyTheme->name }}
                                            </strong>
                                        </td>

                                     

                                        <td>

                                            @if($propertyTheme->status)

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

                                                {{-- Edit --}}
                                                <a href="{{ route(
                                                    'property-themes.index',
                                                    ['edit' => $propertyTheme->id]
                                                ) }}"
                                                   class="btn btn-sm btn-primary">

                                                    Edit

                                                </a>

                                                {{-- Active / Inactive --}}
                                                <form action="{{ route(
                                                          'property-themes.toggle-status',
                                                          $propertyTheme->id
                                                      ) }}"
                                                      method="POST"
                                                      class="d-inline">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm {{ $propertyTheme->status
                                                                ? 'btn-warning'
                                                                : 'btn-success' }}">

                                                        {{ $propertyTheme->status
                                                            ? 'Inactive'
                                                            : 'Active' }}

                                                    </button>

                                                </form>

                                                {{-- Delete --}}
                                                <form action="{{ route(
                                                          'property-themes.destroy',
                                                          $propertyTheme->id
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

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT PROPERTY THEME --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        {{ $editPropertyTheme
                            ? 'Update Property Theme'
                            : 'Add Property Theme' }}

                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ $editPropertyTheme
                              ? route(
                                  'property-themes.update',
                                  $editPropertyTheme->id
                              )
                              : route('property-themes.store') }}"
                          novalidate>

                        @csrf

                        @if($editPropertyTheme)
                            @method('PUT')
                        @endif

                        {{-- Theme Name --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Theme Name
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old(
                                       'name',
                                       $editPropertyTheme->name ?? ''
                                   ) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Wildlife"
                                   maxlength="100">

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
                                    isset($editPropertyTheme)
                                        ? (string) (int) $editPropertyTheme->status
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

                            @if($editPropertyTheme)

                                <a href="{{ route('property-themes.index') }}"
                                   class="btn btn-light border w-50">

                                    Cancel

                                </a>

                            @endif

                            <button type="submit"
                                    class="btn text-white {{ $editPropertyTheme
                                        ? 'w-50'
                                        : 'w-100' }}"
                                    style="background:#1a3d26;">

                                {{ $editPropertyTheme
                                    ? 'Update Property Theme'
                                    : 'Save Property Theme' }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

