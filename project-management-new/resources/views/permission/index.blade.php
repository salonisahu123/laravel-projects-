@extends('layouts.app')

@section('title', 'Role Permissions & Access Control')

@section('css')
<style>
    .perm-action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .perm-action-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }
</style>
@endsection

@section('content')

@php
$permission = DB::table('permissions')->where('role_id', Auth::user()->role_id)->first();
$isAdmin = Auth::user()->is_admin === 'ADM';
$isCompany = Auth::user()->is_admin === 'COM';
@endphp

<!-- HEADER & SCOPE BAR -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-key-2-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Role Permissions Matrix</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size:11px;">
                            {{ count($permissions) }} Configured Matrix
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Manage granular module capabilities (view own, view all, add, edit, delete, status change) for each company role.
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($isAdmin && count($companies) > 0)
                    <form method="GET" action="{{ route('permissions.index') }}" class="d-flex align-items-center gap-2 m-0">
                        <label for="company_filter" class="text-muted small fw-semibold text-nowrap mb-0">
                            <i class="ri-filter-3-line me-1"></i> Filter Company:
                        </label>
                        <select name="company_id" id="company_filter" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width:240px; font-size:12.5px;">
                            <option value="all" {{ (!$filterCompanyId || $filterCompanyId == 'all') ? 'selected' : '' }}>
                                All Companies (Global + Custom)
                            </option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ $filterCompanyId == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }} ({{ $comp->company_code ?? 'COM' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif

                @if($isAdmin || $isCompany || ($permission && $permission->permission_add == 2))
                    <a href="{{ route('permissions.create', ['company_id' => $filterCompanyId]) }}" class="btn btn-primary btn-sm px-3 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-semibold shadow-sm">
                        <i class="ri-add-line fs-5"></i> Configure Role Permissions
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="ri-shield-check-line text-primary"></i> Active Permission Matrix
                </h5>
                <span class="badge bg-light text-muted border" style="font-size:11px;">
                    Showing {{ count($permissions) }} entries
                </span>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="permission-table" style="width:100%">
                        <thead class="table-light text-uppercase text-muted" style="font-size:11.5px; letter-spacing:0.5px;">
                            <tr>
                                <th style="width: 45px;">#</th>
                                <th>Role Name</th>
                                <th>Workspace Scope</th>
                                <th>Module Access Highlights</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $displayIndex = 1; @endphp
                            @forelse($permissions as $index => $perm)
                                @if((int)$perm->role_id === 9 || ($perm->role && in_array(strtolower(trim($perm->role->role_name)), ['super admin', 'superadmin'], true)))
                                    @continue
                                @endif
                                @php
                                    $isGlobalScope = is_null($perm->company_id);
                                    $role = $perm->role;
                                @endphp
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $displayIndex++ }}</td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">{{ $role->role_name ?? 'N/A' }}</div>
                                        <small class="text-muted" style="font-size:11px;">Role ID: #{{ $perm->role_id }}</small>
                                    </td>
                                    <td>
                                        @if($isGlobalScope)
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size:11px;">
                                                <i class="ri-global-line me-1"></i> Global (All Companies)
                                            </span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size:11px;">
                                                <i class="ri-building-line me-1"></i> {{ $perm->company->name ?? 'Company #' . $perm->company_id }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($perm->project_show == 2 || $perm->all_project_view == 2)
                                                <span class="badge bg-light text-primary border" style="font-size:10px;"><i class="ri-folders-line me-1"></i>Projects</span>
                                            @endif
                                            @if($perm->task_show == 2 || $perm->all_task_view == 2)
                                                <span class="badge bg-light text-info border" style="font-size:10px;"><i class="ri-checkbox-circle-line me-1"></i>Tasks</span>
                                            @endif
                                            @if($perm->testing_show == 2 || $perm->all_testing_view == 2)
                                                <span class="badge bg-light text-success border" style="font-size:10px;"><i class="ri-test-tube-line me-1"></i>QA Testing</span>
                                            @endif
                                            @if($perm->lead_show == 2 || $perm->all_lead_view == 2)
                                                <span class="badge bg-light text-danger border" style="font-size:10px;"><i class="ri-user-search-line me-1"></i>CRM</span>
                                            @endif
                                            @if($perm->ticket_show == 2 || $perm->all_ticket_view == 2)
                                                <span class="badge bg-light text-warning border" style="font-size:10px;"><i class="ri-customer-service-2-line me-1"></i>Tickets</span>
                                            @endif
                                            @if($perm->timesheet_show == 2 || $perm->all_timesheet_view == 2)
                                                <span class="badge bg-light text-secondary border" style="font-size:10px;"><i class="ri-time-line me-1"></i>Timesheet</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            @if($isAdmin || $isCompany || ($permission && $permission->permission_show == 2))
                                                <a href="{{ route('permissions.show', $perm->id) }}" class="btn btn-sm btn-light text-info perm-action-btn shadow-sm" title="View Permission Details">
                                                    <i class="ri-eye-line fs-6"></i>
                                                </a>
                                            @endif

                                            @if($isAdmin || $isCompany || ($permission && $permission->permission_edit == 2))
                                                <a href="{{ route('permissions.edit', $perm->id) }}" class="btn btn-sm btn-light text-warning perm-action-btn shadow-sm" title="Edit Permissions">
                                                    <i class="ri-pencil-line fs-6"></i>
                                                </a>
                                            @endif

                                            @if($isAdmin || ($permission && $permission->permission_delete == 2))
                                                <form action="{{ route('permissions.destroy', $perm->id) }}" method="POST" style="display:inline;" class="m-0" onsubmit="return confirm('Delete this permission matrix?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger perm-action-btn shadow-sm" title="Delete">
                                                        <i class="ri-delete-bin-line fs-6"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-muted">
                                        <i class="ri-key-2-line fs-2 d-block mb-1 text-secondary"></i>
                                        No permission records found for this scope.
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

@endsection

@section('script')
<script src="{{ asset('assets/js/permission.js') }}"></script>
@endsection
