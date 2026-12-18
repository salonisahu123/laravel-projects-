@extends('layouts.master')
@section('title') Pricing & Registration Settings @endsection

@section('css')
<style>
    :root {
        --etiop-maroon: #851425;
        --etiop-maroon-hover: #6d101e;
        --etiop-maroon-subtle: rgba(133, 20, 37, 0.08);
    }
    .brand-btn-primary {
        background-color: var(--etiop-maroon) !important;
        border-color: var(--etiop-maroon) !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(133, 20, 37, 0.25);
        transition: all 0.2s ease-in-out;
    }
    .brand-btn-primary:hover {
        background-color: var(--etiop-maroon-hover) !important;
        border-color: var(--etiop-maroon-hover) !important;
        box-shadow: 0 6px 16px rgba(133, 20, 37, 0.35);
        transform: translateY(-1px);
    }
    .card-pricing-box {
        border-radius: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e9ebec;
    }
    .card-pricing-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(18, 38, 63, 0.08);
    }
    .pricing-avatar {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .form-switch-lg .form-check-input {
        width: 3rem;
        height: 1.5rem;
        cursor: pointer;
    }
    .form-switch-lg .form-check-input:checked {
        background-color: var(--etiop-maroon);
        border-color: var(--etiop-maroon);
    }
    .badge-soft-maroon {
        background-color: var(--etiop-maroon-subtle);
        color: var(--etiop-maroon);
        font-weight: 600;
    }
    .stat-chip {
        background: #fff;
        border: 1px solid #e9ebec;
        border-radius: 12px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Dashboards @endslot
@slot('title') Pricing & Registration Settings @endslot
@endcomponent

<div class="row mb-3">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-check-double-line label-icon"></i>
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- 1. LIVE QUICK STATUS CHIPS (DASHBOARD STYLE) -->
<!-- ========================================== -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-chip">
            <div class="pricing-avatar bg-danger-subtle text-danger">
                <i class="ri-store-2-fill fs-22"></i>
            </div>
            <div class="flex-grow-1">
                <span class="text-muted text-uppercase fs-11 fw-semibold">Private Listings</span>
                <h5 class="mb-0 fs-15 fw-bold" id="chip-private-label">
                    {{ empty($config['shop_pricing_rules']['private']['is_free']) ? 'Paid • ₹' . ($config['shop_pricing_rules']['private']['fee'] ?? 999) : 'Free Registration' }}
                </h5>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-chip">
            <div class="pricing-avatar bg-info-subtle text-info">
                <i class="ri-map-pin-user-fill fs-22"></i>
            </div>
            <div class="flex-grow-1">
                <span class="text-muted text-uppercase fs-11 fw-semibold">Public Spots</span>
                <h5 class="mb-0 fs-15 fw-bold" id="chip-public-label">
                    {{ !empty($config['shop_pricing_rules']['public']['is_free']) ? 'Free Spot' : 'Paid • ₹' . ($config['shop_pricing_rules']['public']['fee'] ?? 0) }}
                </h5>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-chip">
            <div class="pricing-avatar bg-success-subtle text-success">
                <i class="ri-government-fill fs-22"></i>
            </div>
            <div class="flex-grow-1">
                <span class="text-muted text-uppercase fs-11 fw-semibold">Government Offices</span>
                <h5 class="mb-0 fs-15 fw-bold" id="chip-gov-label">
                    {{ !empty($config['shop_pricing_rules']['government']['is_free']) ? 'Free Office' : 'Paid • ₹' . ($config['shop_pricing_rules']['government']['fee'] ?? 0) }}
                </h5>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-chip">
            <div class="pricing-avatar bg-warning-subtle text-warning">
                <i class="ri-shield-user-fill fs-22"></i>
            </div>
            <div class="flex-grow-1">
                <span class="text-muted text-uppercase fs-11 fw-semibold">Introductory Free Quota</span>
                <h5 class="mb-0 fs-15 fw-bold">
                    {{ $config['max_free_shops_per_user'] ?? 1 }} Free Shop / User
                </h5>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.pricing.settings.save') }}" method="POST" id="pricingForm">
    @csrf

    <!-- ========================================== -->
    <!-- 2. THREE LISTING PRICING CARDS -->
    <!-- ========================================== -->
    <div class="row g-4 mb-4">

        <!-- CARD 1: PRIVATE LISTINGS -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-pricing-box h-100">
                <div class="card-header border-bottom border-light bg-transparent py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="pricing-avatar bg-danger-subtle text-danger">
                                <i class="ri-store-2-line fs-20"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0 fs-15">Private Businesses</h5>
                                <small class="text-muted">Retailers, agencies & commercial shops</small>
                            </div>
                        </div>
                        <span class="badge badge-soft-danger fs-11 px-2 py-1" id="badge-private-preview">
                            {{ empty($config['shop_pricing_rules']['private']['is_free']) ? 'PAID' : 'FREE' }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Free / Paid Toggle -->
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-light">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="private_free_toggle">
                                Free Registration
                            </label>
                            <p class="text-muted fs-12 mb-0">Allow private shops to register at ₹0</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="private_free_toggle" 
                                   name="private_is_free" value="1" 
                                   {{ !empty($config['shop_pricing_rules']['private']['is_free']) ? 'checked' : '' }}
                                   onchange="toggleListingPricing('private')">
                        </div>
                    </div>

                    <!-- Fee Input -->
                    <div class="mb-4" id="private_fee_group">
                        <label class="form-label fw-semibold text-muted fs-12 text-uppercase">Registration Fee</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light text-dark fw-bold">₹</span>
                            <input type="number" class="form-control" name="private_fee" id="private_fee" 
                                   value="{{ $config['shop_pricing_rules']['private']['fee'] ?? 999 }}" 
                                   min="0" placeholder="999" oninput="updatePreview('private')">
                        </div>
                        <small class="text-muted mt-1 d-block">Applicable when Free Registration is turned OFF.</small>
                    </div>

                    <!-- Subscription Mandatory -->
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="private_sub_toggle">
                                Subscription Mandatory
                            </label>
                            <p class="text-muted fs-12 mb-0">Require active plan to keep shop active</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="private_sub_toggle" 
                                   name="private_subscription_required" value="1"
                                   {{ !empty($config['shop_pricing_rules']['private']['subscription_required']) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 2: PUBLIC LISTINGS -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-pricing-box h-100">
                <div class="card-header border-bottom border-light bg-transparent py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="pricing-avatar bg-info-subtle text-info">
                                <i class="ri-map-pin-user-line fs-20"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0 fs-15">Public Spots</h5>
                                <small class="text-muted">Tourist spots, parks & public landmarks</small>
                            </div>
                        </div>
                        <span class="badge badge-soft-info fs-11 px-2 py-1" id="badge-public-preview">
                            {{ !empty($config['shop_pricing_rules']['public']['is_free']) ? 'FREE' : 'PAID' }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Free / Paid Toggle -->
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-light">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="public_free_toggle">
                                Free Registration
                            </label>
                            <p class="text-muted fs-12 mb-0">Public spots are typically free to register</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="public_free_toggle" 
                                   name="public_is_free" value="1" 
                                   {{ !empty($config['shop_pricing_rules']['public']['is_free']) ? 'checked' : '' }}
                                   onchange="toggleListingPricing('public')">
                        </div>
                    </div>

                    <!-- Fee Input -->
                    <div class="mb-4" id="public_fee_group">
                        <label class="form-label fw-semibold text-muted fs-12 text-uppercase">Registration Fee</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light text-dark fw-bold">₹</span>
                            <input type="number" class="form-control" name="public_fee" id="public_fee" 
                                   value="{{ $config['shop_pricing_rules']['public']['fee'] ?? 0 }}" 
                                   min="0" placeholder="0" oninput="updatePreview('public')">
                        </div>
                        <small class="text-muted mt-1 d-block">Set ₹0 if registration is free.</small>
                    </div>

                    <!-- Subscription Mandatory -->
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="public_sub_toggle">
                                Subscription Mandatory
                            </label>
                            <p class="text-muted fs-12 mb-0">Enforce paid recurring subscription</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="public_sub_toggle" 
                                   name="public_subscription_required" value="1"
                                   {{ !empty($config['shop_pricing_rules']['public']['subscription_required']) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 3: GOVERNMENT LISTINGS -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-pricing-box h-100">
                <div class="card-header border-bottom border-light bg-transparent py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="pricing-avatar bg-success-subtle text-success">
                                <i class="ri-government-line fs-20"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0 fs-15">Government Offices</h5>
                                <small class="text-muted">Municipal, revenue & administrative bodies</small>
                            </div>
                        </div>
                        <span class="badge badge-soft-success fs-11 px-2 py-1" id="badge-gov-preview">
                            {{ !empty($config['shop_pricing_rules']['government']['is_free']) ? 'FREE' : 'PAID' }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Free / Paid Toggle -->
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-light">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="government_free_toggle">
                                Free Registration
                            </label>
                            <p class="text-muted fs-12 mb-0">Citizen administrative listings are free</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="government_free_toggle" 
                                   name="government_is_free" value="1" 
                                   {{ !empty($config['shop_pricing_rules']['government']['is_free']) ? 'checked' : '' }}
                                   onchange="toggleListingPricing('government')">
                        </div>
                    </div>

                    <!-- Fee Input -->
                    <div class="mb-4" id="government_fee_group">
                        <label class="form-label fw-semibold text-muted fs-12 text-uppercase">Registration Fee</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light text-dark fw-bold">₹</span>
                            <input type="number" class="form-control" name="government_fee" id="government_fee" 
                                   value="{{ $config['shop_pricing_rules']['government']['fee'] ?? 0 }}" 
                                   min="0" placeholder="0" oninput="updatePreview('government')">
                        </div>
                        <small class="text-muted mt-1 d-block">Specialized fields are automatically enforced.</small>
                    </div>

                    <!-- Subscription Mandatory -->
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <div>
                            <label class="form-check-label fw-semibold fs-14 mb-0" for="government_sub_toggle">
                                Subscription Mandatory
                            </label>
                            <p class="text-muted fs-12 mb-0">Government office recurring plan</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0">
                            <input class="form-check-input" type="checkbox" id="government_sub_toggle" 
                                   name="government_subscription_required" value="1"
                                   {{ !empty($config['shop_pricing_rules']['government']['subscription_required']) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- 3. INTRODUCTORY & USER QUOTA CONFIGURATION -->
    <!-- ========================================== -->
    <div class="card card-pricing-box mb-4">
        <div class="card-header border-bottom border-light bg-transparent py-3">
            <div class="d-flex align-items-center gap-2">
                <div class="pricing-avatar bg-warning-subtle text-warning">
                    <i class="ri-settings-4-line fs-20"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0 fs-15">Introductory Quotas & Free Trial Policy</h5>
                    <small class="text-muted">Global registration policies governing newly registered shop owners</small>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3">
                        <div>
                            <h6 class="fs-14 fw-semibold mb-1">Global Free Trial Policy</h6>
                            <p class="text-muted fs-12 mb-0">When enabled, any new user can add up to their allowed free quota without paying.</p>
                        </div>
                        <div class="form-check form-switch form-switch-lg mb-0 ms-3">
                            <input class="form-check-input" type="checkbox" id="free_trial_enabled" 
                                   name="free_trial_enabled" value="1"
                                   {{ !empty($config['free_trial_enabled']) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="p-3 bg-light rounded-3">
                        <label class="form-label fw-semibold fs-14 mb-1">Maximum Free Registrations per User</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="ri-store-3-line text-muted"></i></span>
                            <input type="number" class="form-control" name="max_free_shops_per_user" 
                                   value="{{ $config['max_free_shops_per_user'] ?? 1 }}" min="0" max="100">
                        </div>
                        <small class="text-muted mt-1 d-block">After this count is reached, paid checkout or subscription plan is strictly enforced.</small>
                    </div>
                </div>
            </div>

            <!-- Informative Help Box -->
            <div class="alert alert-light border border-light mt-4 mb-0 rounded-3">
                <div class="d-flex gap-3 align-items-start">
                    <i class="ri-information-line fs-20 text-primary mt-1"></i>
                    <div class="fs-13 text-muted">
                        <strong class="text-dark">Instant Real-Time Flutter Synchronization:</strong>
                        All modifications saved here instantly reflect in the mobile app through the <code>GET /api/app-config</code> and <code>GET /api/check-category-fee</code> APIs without requiring an application build or App Store release.
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions Bar -->
        <div class="card-footer bg-light py-3 px-4 border-top border-light d-flex justify-content-between align-items-center">
            <span class="text-muted fs-12">
                <i class="ri-shield-check-line text-success me-1"></i> Changes apply immediately to active database records.
            </span>
            <div class="d-flex gap-2">
                <a href="{{ url('/loginpage') }}" class="btn btn-outline-secondary px-3">
                    Discard
                </a>
                <button type="submit" class="btn brand-btn-primary px-4 fw-semibold">
                    <i class="ri-save-3-line me-1 fs-15 align-middle"></i> Save All Changes
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('script')
<script>
    function toggleListingPricing(type) {
        const toggle = document.getElementById(type + '_free_toggle');
        const isFree = toggle.checked;
        const feeGroup = document.getElementById(type + '_fee_group');
        const feeInput = document.getElementById(type + '_fee');
        const badge = document.getElementById('badge-' + (type === 'government' ? 'gov' : type) + '-preview');

        if (isFree) {
            feeInput.value = 0;
            feeGroup.style.opacity = '0.5';
            badge.className = 'badge badge-soft-success fs-11 px-2 py-1';
            badge.innerText = 'FREE';
        } else {
            if (feeInput.value == 0) {
                feeInput.value = (type === 'private') ? 999 : 499;
            }
            feeGroup.style.opacity = '1';
            badge.className = 'badge badge-soft-danger fs-11 px-2 py-1';
            badge.innerText = 'PAID (₹' + feeInput.value + ')';
        }
        updatePreview(type);
    }

    function updatePreview(type) {
        const toggle = document.getElementById(type + '_free_toggle');
        const isFree = toggle.checked;
        const fee = document.getElementById(type + '_fee').value;
        const badge = document.getElementById('badge-' + (type === 'government' ? 'gov' : type) + '-preview');
        const chip = document.getElementById('chip-' + (type === 'government' ? 'gov' : type) + '-label');

        if (isFree || fee == 0) {
            badge.className = 'badge badge-soft-success fs-11 px-2 py-1';
            badge.innerText = 'FREE';
            if (chip) chip.innerText = 'Free Registration';
        } else {
            badge.className = 'badge badge-soft-danger fs-11 px-2 py-1';
            badge.innerText = 'PAID (₹' + fee + ')';
            if (chip) chip.innerText = 'Paid • ₹' + fee;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        ['private', 'public', 'government'].forEach(function(type) {
            const toggle = document.getElementById(type + '_free_toggle');
            if (toggle && toggle.checked) {
                const feeGroup = document.getElementById(type + '_fee_group');
                if (feeGroup) feeGroup.style.opacity = '0.5';
            }
        });
    });
</script>
@endsection
