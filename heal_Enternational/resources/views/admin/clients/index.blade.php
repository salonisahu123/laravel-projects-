@extends('admin.layouts.app')

@section('title', 'Clients')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Client Management', 'view_all') ||
    PermissionHelper::hasPermission('Client Management', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Clients',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Clients']
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card">

                <div class="card-body">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Client List
                        </h4>

                        @if(PermissionHelper::hasPermission('Client Management', 'add'))
                        <a href="{{ route('admin.clients.create') }}" class="btn btn-success btn-sm">
                            + Add Client
                        </a>
                        @endif

                    </div>
                    
                      <form method="GET" action="{{ route('admin.clients.index') }}" id="clientFilterForm">

    <div class="row mb-3">

        {{-- STATUS --}}
        <div class="col-md-3">
            <label class="form-label fw-bold">Status</label>

            <select name="status" id="statusFilter" class="form-control">
                <option value="">All Status</option>

                <option value="1"
                    {{ request('status') == '1' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0"
                    {{ request('status') == '0' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        {{-- STATE --}}
        <div class="col-md-3">
            <label class="form-label fw-bold">State</label>

            <select name="state" id="stateFilter" class="form-control">
                <option value="">All States</option>

                @foreach($states as $state)
                    <option value="{{ $state }}"
                        {{ request('state') == $state ? 'selected' : '' }}>
                        {{ $state }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- INDUSTRY --}}
        <div class="col-md-3">
            <label class="form-label fw-bold">Industry Type</label>

            <select name="industry_type"
                    id="industryFilter"
                    class="form-control">

                <option value="">All Industries</option>

                @foreach($industries as $industry)
                    <option value="{{ $industry }}"
                        {{ request('industry_type') == $industry ? 'selected' : '' }}>
                        {{ $industry }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- RESET --}}
       <div class="col-md-3">
    <label class="form-label fw-bold">&nbsp;</label>

    <a href="{{ route('admin.clients.index') }}"
       class="btn btn-dark w-100"
       style="height:38px; line-height:26px;">
        Reset Filters
    </a>
</div>

    </div>

</form>
                    
                

                    {{-- TABLE --}}
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped" id="clientTable">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Company</th>
                                    <th>Industry Type</th>
                                    <th>State</th>
                                    <th>Projects</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                                
                       </thead>

                            <tbody>

                                @forelse($clients as $key => $client)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                                @if($client->image)
                                                    <img src="{{ asset($client->image) }}"
                                                        alt="Client Image"
                                                        style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:1px solid #ddd;">
                                                @else
                                                <img src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
                                                     alt="default user"
                                                     style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                                @endif
                                            </td>

                                        <td>{{ $client->name }}</td>

                                        <td>{{ $client->email ?? '-' }}</td>
                                        <td>{{ $client->mobile }}</td>

                                        {{-- COMPANY --}}
                                        <td>{{ $client->company->name ?? '-' }}</td>
                                        <td>{{ $client->company->industry_type ?? '-' }}</td>
                                        <td>{{ $client->company->state ?? '-' }}</td>
                                        <td>
                                        <a href="{{ route('admin.projects.index', ['client_id' => $client->id]) }}"
                                        class="badge badge-info"
                                        title="View client projects"
                                        style="text-decoration:none;">
                                            {{ $client->clientProjects->count() }}
                                            <i class="fa fa-arrow-up-right-from-square ms-1" style="font-size:10px;"></i>
                                        </a>
                                    </td>

                                        {{-- STATUS --}}
                                        <td>
                                            @if($client->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        
                                           <td>{{ $client->created_at->format('d M Y') }}</td>

                                        {{-- ACTIONS --}}
                                        <td class="d-flex gap-2">

                                            {{-- VIEW --}}
                                            @if(
                                                PermissionHelper::hasPermission('Client Management', 'view_all') ||
                                                PermissionHelper::hasPermission('Client Management', 'view_own')
                                            )
                                            <a href="{{ route('admin.clients.show', $client->id) }}"
                                               class="btn btn-info btn-sm">
                                                View
                                            </a>
                                            @endif

                                            {{-- EDIT --}}
                                                @if(PermissionHelper::hasPermission('Client Management', 'edit'))
                                                    <a href="{{ route('admin.clients.edit', $client->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                         Edit
                                                    </a>
                                                @endif
                                                
                                               <!-- <a href="{{ route('admin.projects.index',['client'=>$client->id]) }}"-->
                                               <!--    class="btn btn-warning btn-sm">-->
                                               <!--     Projects-->
                                               <!-- </a>-->
                                                
                                               <!--<a href="{{ route('admin.clients.documents', $client->id) }}"-->
                                               <!--    class="btn btn-secondary btn-sm">-->
                                               <!--     Documents-->
                                               <!-- </a>-->
                                                
                                               <!-- <a href="#"-->
                                               <!--    class="btn btn-success btn-sm">-->
                                               <!--      Message-->
                                               <!-- </a>-->
                                                
                                                {{-- ACTIVE / INACTIVE --}}
                                                @if(PermissionHelper::hasPermission('Client Management', 'change_status'))
                                                 <form action="{{ route('admin.clients.toggleStatus',$client->id) }}"
                                                      method="POST"
                                                      class="status-form">
                                                
                                                    @csrf
                                                
                                                    <button type="button"
                                                            class="btn btn-sm status-btn {{ $client->is_active ? 'btn-warning' : 'btn-success' }}">
                                                
                                                        {{ $client->is_active ? 'Inactive' : 'Active' }}
                                                
                                                    </button>
                                                
                                                </form>
                                                @endif



                                                {{-- DELETE (optional but recommended) --}}
                                                @if(PermissionHelper::hasPermission('Client Management', 'delete'))
                                                    <form action="{{ route('admin.clients.destroy', $client->id) }}"
                                                        method="POST"
                                                        class="d-inline delete-form">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="button"
                                                                class="btn btn-danger btn-sm delete-btn">
                                                           Delete
                                                        </button>

                                                    </form>
                                                @endif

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

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view clients.
    </div>
</div>

@endif

@endsection

@push('scripts')

<script>
    
 $('#statusFilter, #stateFilter, #industryFilter').on('change', function () {
    $('#clientFilterForm').submit();
});
    
    $(document).on('click', '.status-btn', function () {

    let form = $(this).closest('form');
    let actionText = $(this).text().trim();

    Swal.fire({
        title: 'Confirm Status Change',
        text: 'Do you want to ' + actionText + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {
            form.submit();
        }

    });

});
    
$(document).ready(function () {

    $('#clientTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });

    // DELETE CONFIRM
    $(document).on('click', '.delete-btn', function () {

        let form = $(this).closest('form');

        Swal.fire({
            title: "Are you sure?",
            text: "This client will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});
</script>

@endpush