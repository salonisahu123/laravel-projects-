@extends('layouts.app')

@section('title', 'My Companies - Multi-Tenant Workspace Hub')

@section('css')
<style>
    .company-stat-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 16px 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .company-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    }
    .company-stat-icon {
        width: 50px;
        height: 50px;
        min-width: 50px;
        min-height: 50px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .company-stat-card:hover .company-stat-icon {
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    .company-logo-avatar {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #ffffff;
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        margin-right: 12px;
    }
    .company-logo-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .table > :not(caption) > * > * {
        padding: 12px 14px;
        vertical-align: middle;
    }
</style>
@endsection

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
$currentActiveCompany = \App\Services\TenantManager::getActiveCompany();
@endphp

<!-- HERO BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-building-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">My Companies</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1" style="font-size:11px;">
                            {{ count($companies) }} Registered
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Manage all company tenant workspaces. Switch between companies to filter the entire ERP &amp; CRM data.
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_add == 2))
                    <a href="{{ route('companies.create') }}" class="btn btn-primary btn-sm px-3 py-2 rounded-pill d-flex align-items-center gap-2 fw-semibold shadow-sm">
                        <i class="ri-add-line fs-5"></i> Register New Company
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="company-stat-card d-flex align-items-center justify-content-between">
            <div class="flex-grow-1 min-w-0 me-3">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px; font-size:11px;">Total Workspaces</span>
                <h3 class="fw-bold mb-0 text-dark mt-1">{{ count($companies) }}</h3>
                <span class="text-success small fw-medium d-inline-flex align-items-center gap-1 mt-1">
                    <i class="ri-check-double-line"></i> Active Multi-Tenant System
                </span>
            </div>
            <div class="company-stat-icon bg-primary-subtle text-primary border border-primary-subtle">
                <i class="ri-building-4-line"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="company-stat-card d-flex align-items-center justify-content-between">
            <div class="flex-grow-1 min-w-0 me-3">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px; font-size:11px;">Currently Managing</span>
                <h5 class="fw-bold mb-0 text-primary mt-1 text-truncate" title="{{ $currentActiveCompany ? $currentActiveCompany->name : 'All Companies (Global View)' }}">
                    {{ $currentActiveCompany ? $currentActiveCompany->name : 'All Companies (Global)' }}
                </h5>
                @if($currentActiveCompany)
                    <span class="badge bg-primary text-white mt-1 px-2 py-0.5" style="font-size:11px;">
                        <i class="ri-building-line me-1"></i>{{ $currentActiveCompany->company_code }}
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-muted border border-secondary-subtle mt-1 px-2 py-0.5" style="font-size:11px;">
                        <i class="ri-global-line me-1"></i>Master Scope Active
                    </span>
                @endif
            </div>
            <div class="company-stat-icon bg-info-subtle text-info border border-info-subtle">
                <i class="ri-eye-line"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="company-stat-card d-flex align-items-center justify-content-between">
            <div class="flex-grow-1 min-w-0 me-3">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px; font-size:11px;">Quick Scope Switch</span>
                <form id="companyScopeForm" action="{{ route('tenant.switch') }}" method="POST" class="mt-1 mb-0">
                    @csrf
                    <select name="company_id" id="companyFilter" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size:12.5px;">
                        <option value="all" {{ !$activeCompanyId ? 'selected' : '' }}>
                            All Companies (Global View)
                        </option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ $activeCompanyId == $company->id ? 'selected' : '' }}>
                                {{ $company->name }} ({{ $company->company_code ?? 'COM' }})
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="company-stat-icon bg-warning-subtle text-warning border border-warning-subtle">
                <i class="ri-exchange-line"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow-sm border-0" style="border-radius:14px;">

            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="ri-table-line text-primary"></i> Company Workspace Directory
                </h5>
            </div>

            <div class="card-body p-3">

                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_show == 2))

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="company-table" style="width:100%">
                        <thead class="table-light text-uppercase text-muted" style="font-size:11.5px; letter-spacing:0.5px;">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th>Company &amp; Workspace</th>
                                <th>Owner / Representative</th>
                                <th>Email &amp; Website</th>
                                <th>Contact Mobile</th>
                                <th>Industry</th>
                                <th class="text-center" style="width: 140px;">Manage Workspace</th>
                                <th class="text-end" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($companies as $index => $company)
                                @php
                                    $isCurrentActive = (int)$activeCompanyId === (int)$company->id;
                                    $words = preg_split('/\s+/', trim($company->name ?: 'C'));
                                    $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                @endphp
                                <tr data-company-id="{{ $company->id }}" class="{{ $isCurrentActive ? 'table-primary-subtle' : '' }}">

                                    <td class="text-muted fw-semibold">{{ $index + 1 }}</td>

                                    <!-- COMPANY & WORKSPACE -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="company-logo-avatar me-3">
                                                @if($company->image && file_exists(public_path('uploads/company/' . $company->image)))
                                                    <img src="{{ asset('uploads/company/' . $company->image) }}" alt="{{ $company->name }}">
                                                @else
                                                    <span>{{ $initials }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <strong class="text-dark fs-6">{{ $company->name }}</strong>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:10px;">
                                                        {{ $company->company_code }}
                                                    </span>
                                                </div>
                                                <span class="text-muted small d-block mt-1">
                                                    slug: <code>{{ $company->company_slug ?? strtolower(str_replace(' ', '-', $company->name)) }}</code>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- OWNER -->
                                    <td>
                                        @php
                                            $ownerName = trim(($company->owner_fname ?? '') . ' ' . ($company->owner_lname ?? ''));
                                        @endphp
                                        <div class="fw-medium text-dark">{{ $ownerName ?: 'Company Admin' }}</div>
                                        <span class="text-muted small">Primary Owner</span>
                                    </td>

                                    <!-- EMAIL & WEBSITE -->
                                    <td>
                                        <div>
                                            <a href="mailto:{{ $company->email }}" class="text-primary text-decoration-none small">
                                                <i class="ri-mail-line me-1"></i>{{ $company->email }}
                                            </a>
                                        </div>
                                        @if($company->website)
                                            <div>
                                                <a href="{{ str_starts_with($company->website, 'http') ? $company->website : 'https://' . $company->website }}"
                                                   target="_blank" class="text-muted small text-truncate d-inline-block" style="max-width:180px;">
                                                    <i class="ri-global-line me-1"></i>{{ $company->website }}
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <!-- MOBILE -->
                                    <td>
                                        @if($company->mobile_no)
                                            <a href="tel:{{ $company->mobile_no }}" class="text-dark text-decoration-none small">
                                                <i class="ri-phone-line me-1 text-success"></i>{{ $company->mobile_no }}
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <!-- INDUSTRY -->
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-1" style="font-size:11px;">
                                            {{ $company->industry ?? 'IT Services' }}
                                        </span>
                                    </td>

                                    <!-- SWITCH WORKSPACE BUTTON -->
                                    <td class="text-center">
                                        @if(Auth::user()->is_admin == 'ADM')
                                            <form action="{{ route('tenant.switch') }}" method="POST" class="d-inline-block m-0">
                                                @csrf
                                                <input type="hidden" name="company_id" value="{{ $company->id }}">
                                                @if($isCurrentActive)
                                                    <button type="button" class="btn btn-sm btn-success px-3 py-1 rounded-pill" style="cursor:default; font-size:11px;" title="You are currently viewing this company">
                                                        <i class="ri-checkbox-circle-fill me-1"></i> Active Scope
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-outline-primary px-3 py-1 rounded-pill shadow-sm" style="font-size:11px;" title="Switch dashboard and all modules to this company">
                                                        <i class="ri-login-box-line me-1"></i> Manage Company
                                                    </button>
                                                @endif
                                            </form>
                                        @endif
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_show == 2))
                                                <a href="{{ route('companies.show', $company->id) }}"
                                                   class="btn btn-sm btn-light text-info rounded-circle shadow-sm"
                                                   style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                                                   title="View Workspace Details">
                                                    <i class="ri-eye-line fs-6"></i>
                                                </a>
                                            @endif

                                            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_edit == 2))
                                                <a href="{{ route('companies.edit', $company->id) }}"
                                                   class="btn btn-sm btn-light text-warning rounded-circle shadow-sm"
                                                   style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                                                   title="Edit Company Details">
                                                    <i class="ri-pencil-line fs-6"></i>
                                                </a>
                                            @endif

                                            @if(Auth::user()->is_admin == 'ADM')
                                                <a href="{{ route('companies.modules', $company->id) }}"
                                                   class="btn btn-sm btn-light text-primary rounded-circle shadow-sm"
                                                   style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                                                   title="Manage Company Module Permissions (Subscription & Features)">
                                                    <i class="ri-shield-keyhole-line fs-6"></i>
                                                </a>
                                            @endif

                                            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_delete == 2))
                                                <form action="{{ route('companies.destroy', $company->id) }}"
                                                      method="POST" style="display:inline-block;" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-light text-danger rounded-circle sa-warning shadow-sm"
                                                            style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                                                            title="Delete Company & Cascade Data">
                                                        <i class="ri-delete-bin-line fs-6"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @else
                    <div class="alert alert-danger p-4 text-center rounded-3">
                        <i class="ri-lock-line fs-1 d-block mb-2"></i>
                        You do not have permission to view the company directory.
                    </div>
                @endif

            </div>

        </div>
    </div>
</div>

@endsection

@section('script')
<script>
$(function () {
    let table;

    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#company-table')) {
            $('#company-table').DataTable().destroy();
        }

        table = $('#company-table').DataTable({
            dom:
                "<'row mb-3 align-items-center'<'col-md-6 d-flex align-items-center gap-2'B><'col-md-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-3 align-items-center'<'col-md-5'i><'col-md-7'p>>",

            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-light border' },
                { extend: 'csv', className: 'btn btn-sm btn-light border' },
                { extend: 'excel', className: 'btn btn-sm btn-light border' },
                { extend: 'pdf', className: 'btn btn-sm btn-light border' },
                { extend: 'print', className: 'btn btn-sm btn-light border' }
            ],
            responsive: true,
            pageLength: 10
        });
    }

    $(document).on('click', '.sa-warning', function () {
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Delete this Company?',
            text: "All associated departments, projects, and data tied to this company will be affected!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete company'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    initDataTable();
});
</script>
@endsection
