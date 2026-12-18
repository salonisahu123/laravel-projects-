@extends('layouts.app')

@section('title', 'Manage Company Module Permissions — ' . $company->name)

@section('css')
<style>
    .module-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .module-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        transform: translateY(-2px);
    }
    .module-card.is-disabled {
        background: #fafbfd;
        opacity: 0.75;
    }
    .module-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        min-height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .form-switch .form-check-input {
        width: 2.8em;
        height: 1.5em;
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }
    .category-section-title {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .category-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }
    .company-banner-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        color: #ffffff;
        padding: 24px 28px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
    }
    .preset-btn {
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 14px;
        transition: all 0.2s ease;
    }
</style>
@endsection

@section('content')

@php
    $words = preg_split('/\s+/', trim($company->name ?: 'C'));
    $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
    $categories = [
        'Work & Delivery' => ['projects', 'tasks', 'planning', 'timesheets', 'testings', 'performance'],
        'CRM & Sales'     => ['leads', 'clients', 'quotations'],
        'Collaboration'   => ['chats', 'meetings', 'tickets'],
        'Organization'    => ['employees', 'departments', 'teams'],
        'Access & Security' => ['roles_permissions'],
    ];
@endphp

{{-- ========================================================= --}}
{{-- 1. COMPANY BANNER & CONTROLS                              --}}
{{-- ========================================================= --}}
<div class="company-banner-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow" style="width:54px; height:54px; font-size:22px; font-weight:800; flex-shrink:0;">
                @if($company->image && file_exists(public_path('uploads/company/' . $company->image)))
                    <img src="{{ asset('uploads/company/' . $company->image) }}" alt="{{ $company->name }}" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">
                @else
                    {{ $initials }}
                @endif
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h3 class="mb-0 fw-bold text-white">{{ $company->name }}</h3>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:11px;">
                        {{ $company->company_code ?? 'COM' }}
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:11px;">
                        Active Tenant Workspace
                    </span>
                </div>
                <p class="text-slate-300 small mb-0 mt-1" style="color:#94a3b8;">
                    <i class="ri-shield-keyhole-line me-1 text-warning"></i> Super Admin Module Access Control &bull;
                    Toggle which modules are accessible to this company's users and employees.
                </p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('companies.index') }}" class="btn btn-outline-light btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Directory
            </a>
        </div>
    </div>

    {{-- QUICK PRESETS --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
        <div class="d-flex align-items-center gap-2">
            <span class="text-white-50 small me-1"><i class="ri-magic-line me-1"></i> Quick Presets:</span>
            <button type="button" class="btn btn-sm btn-light preset-btn text-primary" onclick="setAllModules(true)">
                <i class="ri-checkbox-multiple-line me-1"></i> Enable All
            </button>
            <button type="button" class="btn btn-sm btn-outline-light preset-btn" onclick="applyPreset(['projects', 'tasks', 'planning', 'timesheets', 'chats', 'employees', 'departments', 'teams', 'roles_permissions'])">
                <i class="ri-briefcase-line me-1"></i> Work &amp; Delivery Suite
            </button>
            <button type="button" class="btn btn-sm btn-outline-light preset-btn" onclick="applyPreset(['leads', 'clients', 'quotations', 'tickets', 'chats', 'roles_permissions'])">
                <i class="ri-user-search-line me-1"></i> CRM &amp; Sales Suite
            </button>
            <button type="button" class="btn btn-sm btn-outline-light preset-btn text-warning" onclick="setAllModules(false)">
                <i class="ri-close-circle-line me-1"></i> Disable All
            </button>
        </div>

        <div>
            <span class="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill" id="enabledCountBadge">
                Calculating...
            </span>
        </div>
    </div>
</div>

{{-- ========================================================= --}}
{{-- 2. MODULE TOGGLES FORM                                    --}}
{{-- ========================================================= --}}
<form id="companyModulesForm" action="{{ route('companies.modules.update', $company->id) }}" method="POST">
    @csrf

    @foreach($categories as $categoryName => $modKeys)
        <div class="mb-4">
            <div class="category-section-title">
                <i class="ri-apps-2-line"></i> {{ $categoryName }}
            </div>

            <div class="row g-3">
                @foreach($modKeys as $mKey)
                    @php
                        $meta = $modulesMetadata[$mKey] ?? [
                            'name' => ucfirst($mKey),
                            'icon' => 'ri-apps-line',
                            'color' => '#3b82f6',
                            'description' => 'Feature access for ' . $mKey,
                        ];
                        $isEnabled = (bool)($companyModules->{$mKey} ?? true);
                    @endphp
                    <div class="col-xl-4 col-md-6">
                        <div class="module-card {{ $isEnabled ? '' : 'is-disabled' }}" id="card_{{ $mKey }}">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="module-icon" style="background-color: {{ $meta['color'] }}15; color: {{ $meta['color'] }};">
                                            <i class="{{ $meta['icon'] }}"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $meta['name'] }}</h6>
                                            <span class="badge bg-light text-muted border" style="font-size:10px;">{{ $mKey }}</span>
                                        </div>
                                    </div>

                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input module-checkbox"
                                               type="checkbox"
                                               role="switch"
                                               name="modules[{{ $mKey }}]"
                                               value="1"
                                               id="mod_{{ $mKey }}"
                                               {{ $isEnabled ? 'checked' : '' }}
                                               onchange="toggleModuleCard('{{ $mKey }}', this.checked)">
                                    </div>
                                </div>

                                <p class="text-muted small mb-0" style="font-size:12.5px; line-height:1.45;">
                                    {{ $meta['description'] }}
                                </p>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-3 mt-3 border-top border-light">
                                <span class="status-indicator-tag badge {{ $isEnabled ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-muted border' }}"
                                      id="badge_{{ $mKey }}"
                                      style="font-size:11px;">
                                    <i class="{{ $isEnabled ? 'ri-checkbox-circle-fill' : 'ri-close-circle-line' }} me-1"></i>
                                    {{ $isEnabled ? 'Active in Workspace' : 'Disabled / Hidden' }}
                                </span>
                                <small class="text-muted" style="font-size:11px;">
                                    {{ $isEnabled ? 'Visible to Users' : 'Restricted' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    {{-- STICKY SAVE FOOTER --}}
    <div class="p-3 bg-white rounded-3 shadow-sm border d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4">
        <div class="d-flex align-items-center gap-2">
            <i class="ri-information-line text-primary fs-5"></i>
            <span class="small text-muted">
                Changes take effect immediately across sidebar menus, dashboards, and role permissions for all users of <strong>{{ $company->name }}</strong>.
            </span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('companies.index') }}" class="btn btn-light px-4 rounded-pill">Cancel</a>
            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm d-flex align-items-center gap-1.5 fw-semibold">
                <i class="ri-save-line fs-5"></i> Save Module Permissions
            </button>
        </div>
    </div>
</form>

@endsection

@section('script')
<script>
    function toggleModuleCard(key, isChecked) {
        const card = document.getElementById('card_' + key);
        const badge = document.getElementById('badge_' + key);

        if (isChecked) {
            card.classList.remove('is-disabled');
            badge.className = 'status-indicator-tag badge bg-success-subtle text-success border border-success-subtle';
            badge.innerHTML = '<i class="ri-checkbox-circle-fill me-1"></i> Active in Workspace';
        } else {
            card.classList.add('is-disabled');
            badge.className = 'status-indicator-tag badge bg-secondary-subtle text-muted border';
            badge.innerHTML = '<i class="ri-close-circle-line me-1"></i> Disabled / Hidden';
        }
        updateEnabledCount();
    }

    function setAllModules(enable) {
        document.querySelectorAll('.module-checkbox').forEach(cb => {
            cb.checked = enable;
            const key = cb.id.replace('mod_', '');
            toggleModuleCard(key, enable);
        });
    }

    function applyPreset(allowedKeys) {
        document.querySelectorAll('.module-checkbox').forEach(cb => {
            const key = cb.id.replace('mod_', '');
            const enable = allowedKeys.includes(key);
            cb.checked = enable;
            toggleModuleCard(key, enable);
        });
    }

    function updateEnabledCount() {
        const total = document.querySelectorAll('.module-checkbox').length;
        const enabled = document.querySelectorAll('.module-checkbox:checked').length;
        const badge = document.getElementById('enabledCountBadge');
        if (badge) {
            badge.innerHTML = `<i class="ri-check-line me-1"></i> ${enabled} of ${total} Modules Enabled`;
        }
    }

    document.addEventListener('DOMContentLoaded', updateEnabledCount);
</script>
@endsection
