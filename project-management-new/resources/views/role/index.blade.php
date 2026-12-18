@extends('layouts.app')

@section('title', 'Role Management — Multi-Tenant Workspaces')

@section('css')
<style>
    .role-action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .role-action-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }
    /* Professional Select2 Styling */
    .select2-container--default .select2-selection--single {
        height: 40px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single:hover {
        border-color: #94a3b8 !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        color: #1e293b !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        padding-left: 10px !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 10px !important;
    }
    .select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1) !important;
        overflow: hidden !important;
        z-index: 1060 !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 13px !important;
        color: #334155 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #e0e7ff !important;
        color: #3730a3 !important;
        font-weight: 600 !important;
    }
</style>
@endsection

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$isAdmin = Auth::user()->is_admin === 'ADM';
$isCompany = Auth::user()->is_admin === 'COM';
@endphp

<!-- HEADER & SCOPE BAR -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-shield-user-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Roles Management</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size:11px;">
                            {{ count($roles) }} Total Roles
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Configure workspace roles for each company tenant. Granular module permissions can be assigned to each role.
                    </p>
                </div>
            </div>

            @if($isAdmin && count($companies) > 0)
                <div class="d-flex align-items-center gap-2">
                    <form method="GET" action="{{ route('roles.index') }}" class="d-flex align-items-center gap-2 m-0">
                        <label for="company_filter" class="text-muted small fw-semibold text-nowrap mb-0">
                            <i class="ri-filter-3-line me-1"></i> Filter Company:
                        </label>
                        <select name="company_id" id="company_filter" class="form-select form-select-sm select2-tenant" onchange="this.form.submit()" style="min-width:240px; font-size:12.5px;">
                            <option value="all" data-icon="ri-global-line text-primary" data-code="Global" {{ (!$filterCompanyId || $filterCompanyId == 'all') ? 'selected' : '' }}>
                                All Companies (Global + Custom)
                            </option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" data-icon="ri-building-line text-secondary" data-code="{{ $comp->company_code ?? 'COM' }}" {{ $filterCompanyId == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }} ({{ $comp->company_code ?? 'COM' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">

    <!-- ================= TABLE ================= -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="ri-list-check text-primary"></i> Defined Roles
                </h5>
                <span class="badge bg-light text-muted border" style="font-size:11px;">
                    Showing {{ count($roles) }} role(s)
                </span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase text-muted" style="font-size:11.5px; letter-spacing:0.5px;">
                            <tr>
                                <th style="width: 45px;" class="ps-3">#</th>
                                <th>Role Name</th>
                                <th>Scope &amp; Tenant</th>
                                <th>Permissions</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $displayIndex = 1; @endphp
                            @forelse($roles as $key => $role)
                                @if((int)$role->id === 9 || in_array(strtolower(trim($role->role_name)), ['super admin', 'superadmin'], true))
                                    @continue
                                @endif
                                @php
                                    $isGlobalRole = ($role->role_type === 'global' || is_null($role->company_id));
                                    $canManage = $isAdmin || (!$isGlobalRole && ($isCompany || ($permission && $permission->role_edit == 2)));
                                @endphp
                                <tr>
                                    <td class="ps-3 text-muted fw-semibold">{{ $displayIndex++ }}</td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">{{ $role->role_name }}</div>
                                        <small class="text-muted" style="font-size:11px;">ID: #{{ $role->id }}</small>
                                    </td>
                                    <td>
                                        @if($isGlobalRole)
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size:11px;">
                                                <i class="ri-global-line me-1"></i> Global / System
                                            </span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size:11px;">
                                                <i class="ri-building-line me-1"></i> {{ $role->company->name ?? 'Company #' . $role->company_id }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $rolePerm = \App\Models\Permission::where('role_id', $role->id)->first();
                                        @endphp
                                        @if($rolePerm)
                                            <a href="{{ route('permissions.edit', $rolePerm->id) }}" class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 text-decoration-none d-inline-flex align-items-center gap-1" title="View & Edit permissions for this role">
                                                <i class="ri-key-2-line"></i> Configured &bull; Edit
                                            </a>
                                        @else
                                            <a href="{{ route('permissions.create', ['role_id' => $role->id]) }}" class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 text-decoration-none d-inline-flex align-items-center gap-1" title="Set permissions for this role">
                                                <i class="ri-add-circle-line"></i> Set Permissions
                                            </a>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            @if($canManage)
                                                <a href="{{ route('roles.index', ['edit' => $role->id, 'company_id' => $filterCompanyId]) }}"
                                                   class="btn btn-sm btn-light text-warning role-action-btn shadow-sm"
                                                   title="Edit Role">
                                                    <i class="ri-pencil-line fs-6"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-light text-muted role-action-btn" disabled title="System global role protected">
                                                    <i class="ri-lock-line fs-6"></i>
                                                </button>
                                            @endif

                                            @if($canManage && !in_array($role->id, [9, 10, 11, 12]))
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline;" class="m-0" onsubmit="return confirm('Delete role \'{{ $role->role_name }}\'?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger role-action-btn shadow-sm" title="Delete Role">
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
                                        <i class="ri-shield-line fs-2 d-block mb-1 text-secondary"></i>
                                        No roles found for this company workspace scope.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= FORM ================= -->
    <div class="col-lg-5">
        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="{{ isset($editRole) ? 'ri-pencil-line text-warning' : 'ri-add-circle-line text-primary' }}"></i>
                    {{ isset($editRole) ? 'Edit Role' : 'Create New Role' }}
                </h5>
                @if(isset($editRole))
                    <a href="{{ route('roles.index', ['company_id' => $filterCompanyId]) }}" class="btn btn-sm btn-light text-muted">
                        <i class="ri-close-line me-1"></i> Cancel
                    </a>
                @endif
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ isset($editRole) ? route('roles.update', $editRole->id) : route('roles.store') }}">
                    @csrf
                    @if(isset($editRole))
                        @method('PUT')
                    @endif

                    <!-- ROLE NAME -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Role Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-shield-line text-muted"></i></span>
                            <input type="text"
                                   name="role_name"
                                   class="form-control border-start-0"
                                   placeholder="e.g. Lead QA Engineer, Project Manager..."
                                   value="{{ old('role_name', $editRole->role_name ?? '') }}"
                                   required>
                        </div>
                    </div>

                    <!-- COMPANY / TENANT SCOPE (FOR SUPER ADMIN) -->
                    @if($isAdmin)
                        <div class="mb-3">
                            <label for="assign_company_tenant" class="form-label fw-semibold text-dark small d-flex align-items-center justify-content-between">
                                <span>Assign to Company Tenant <span class="text-danger">*</span></span>
                            </label>
                            <select name="company_id" id="assign_company_tenant" class="form-select select2-tenant">
                                <option value="global" data-icon="ri-global-line text-primary" data-code="Global" {{ (isset($editRole) && is_null($editRole->company_id)) ? 'selected' : '' }}>
                                    Global Scope (All Companies)
                                </option>
                                @foreach($companies as $c)
                                    @php
                                        $selected = false;
                                        if (isset($editRole)) {
                                            $selected = ($editRole->company_id == $c->id);
                                        } else {
                                            $selected = ($filterCompanyId == $c->id);
                                        }
                                    @endphp
                                    <option value="{{ $c->id }}" data-icon="ri-building-line text-secondary" data-code="{{ $c->company_code ?? 'COM' }}" {{ $selected ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->company_code ?? 'COM' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">
                                Company-specific roles only apply to employees and users within that selected tenant workspace.
                            </small>
                        </div>
                    @else
                        <div class="mb-3 p-3 rounded bg-light border">
                            <span class="small text-muted d-block fw-semibold">Tenant Workspace:</span>
                            <strong class="text-dark small d-flex align-items-center gap-1 mt-0.5">
                                <i class="ri-building-line text-primary"></i> {{ Auth::user()->is_admin === 'COM' ? Auth::user()->name : 'Current Company Workspace' }}
                            </strong>
                        </div>
                    @endif

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="{{ isset($editRole) ? 'ri-save-line' : 'ri-check-line' }}"></i>
                            {{ isset($editRole) ? 'Update Role' : 'Create Role' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script>
$(document).ready(function() {
    function formatTenantOption(opt) {
        if (!opt.id) {
            return opt.text;
        }
        var $el = $(opt.element);
        var iconClass = $el.data('icon') || 'ri-building-line text-secondary';
        var code = $el.data('code') || '';
        
        var $html = $(
            '<div class="d-flex align-items-center justify-content-between w-100 py-1">' +
                '<div class="d-flex align-items-center gap-2">' +
                    '<i class="' + iconClass + ' fs-5"></i>' +
                    '<span class="fw-medium text-dark">' + opt.text.trim() + '</span>' +
                '</div>' +
                (code ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size:10px;">' + code + '</span>' : '') +
            '</div>'
        );
        return $html;
    }

    function formatTenantSelection(opt) {
        if (!opt.id) {
            return opt.text;
        }
        var $el = $(opt.element);
        var iconClass = $el.data('icon') || 'ri-building-line text-secondary';
        return $(
            '<span class="d-inline-flex align-items-center gap-2">' +
                '<i class="' + iconClass + ' fs-6"></i>' +
                '<span class="fw-semibold text-dark">' + opt.text.trim() + '</span>' +
            '</span>'
        );
    }

    if ($.fn.select2) {
        $('.select2-tenant').select2({
            templateResult: formatTenantOption,
            templateSelection: formatTenantSelection,
            width: '100%'
        });
    }
});
</script>
@endsection
