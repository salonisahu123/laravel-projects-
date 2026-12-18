@extends('admin.layouts.app')

@section('title', 'Labels')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Labels',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Labels']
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

        {{-- LEFT SIDE: LABEL LIST --}}
        <div class="col-lg-7 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        Label List
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead style="background:#676846; color:#ffffff;">

                                <tr>
                                    <th width="70">#</th>
                                    <th>Label Name</th>
                                    <th>Slug</th>
                                    <th width="120">Applies To</th>
                                    <th width="100">Status</th>
                                    <th width="240">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($labels as $key => $label)

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $label->name }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $label->slug }}
                                            </span>
                                        </td>

                                        <td>

                                            @if($label->applies_to === 'property')

                                                <span class="badge bg-primary">
                                                    Property
                                                </span>

                                            @elseif($label->applies_to === 'asset')

                                                <span class="badge bg-warning text-dark">
                                                    Asset
                                                </span>

                                            @else

                                                <span class="badge bg-secondary">
                                                    Both
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            @if($label->status)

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
                                                    'labels.index',
                                                    ['edit' => $label->id]
                                                ) }}"
                                                   class="btn btn-sm btn-primary">

                                                    Edit

                                                </a>

                                                <form action="{{ route(
                                                          'labels.toggle-status',
                                                          $label->id
                                                      ) }}"
                                                      method="POST"
                                                      class="d-inline">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm {{ $label->status
                                                                ? 'btn-warning'
                                                                : 'btn-success' }}">

                                                        {{ $label->status
                                                            ? 'Inactive'
                                                            : 'Active' }}

                                                    </button>

                                                </form>

                                                <form action="{{ route(
                                                          'labels.destroy',
                                                          $label->id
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

                                            No labels found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE: ADD / EDIT LABEL --}}
        <div class="col-lg-5 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        {{ $editLabel
                            ? 'Update Label'
                            : 'Add Label' }}

                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ $editLabel
                              ? route('labels.update', $editLabel->id)
                              : route('labels.store') }}"
                          novalidate>

                        @csrf

                        @if($editLabel)
                            @method('PUT')
                        @endif

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Label Name
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old(
                                       'name',
                                       $editLabel->name ?? ''
                                   ) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Featured"
                                   maxlength="100">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Applies To
                                <span class="text-danger">*</span>

                            </label>

                            @php
                                $selectedAppliesTo = old(
                                    'applies_to',
                                    $editLabel->applies_to ?? 'both'
                                );
                            @endphp

                            <select name="applies_to"
                                    class="form-control @error('applies_to') is-invalid @enderror">

                                <option value="property"
                                    {{ $selectedAppliesTo === 'property' ? 'selected' : '' }}>

                                    Hotel Property

                                </option>

                                <option value="asset"
                                    {{ $selectedAppliesTo === 'asset' ? 'selected' : '' }}>

                                    Hotel Assets

                                </option>

                                <option value="both"
                                    {{ $selectedAppliesTo === 'both' ? 'selected' : '' }}>

                                    Both Modules

                                </option>

                            </select>

                            @error('applies_to')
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
                                    isset($editLabel)
                                        ? (string) (int) $editLabel->status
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

                            @if($editLabel)

                                <a href="{{ route('labels.index') }}"
                                   class="btn btn-light border w-50">

                                    Cancel

                                </a>

                            @endif

                            <button type="submit"
                                    class="btn text-white {{ $editLabel
                                        ? 'w-50'
                                        : 'w-100' }}"
                                    style="background:#1a3d26;">

                                {{ $editLabel
                                    ? 'Update Label'
                                    : 'Save Label' }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection