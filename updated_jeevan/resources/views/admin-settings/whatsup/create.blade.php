@php
$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
$currentQuota = $quota ?? 0;
$isAdmin = strtolower(Auth::user()->is_admin) === 'admin';
$bankName = $bloodBankUser->blood_bank_name ?? (Auth::user()->blood_bank_name ?? 'Blood Bank');

// Calculate counts for campaign pills
$countThankYouCert = $donors->filter(fn($d) => $d->has_certificate)->count();
$countThankYouTestCert = $donors->filter(fn($d) => $d->has_test_reports)->count();
$countBirthdayToday = $donors->filter(fn($d) => $d->is_birthday_today)->count();
$countBirthdayMonth = $donors->filter(fn($d) => $d->is_birthday_month)->count();
$countEligible = $donors->filter(fn($d) => $d->is_eligible)->count();
$countAll = $donors->count();
@endphp

<style>
.hidden { display: none; }

/* Sidebar active + hover */
#sidebarnav .sidebar-link.active,
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

#sidebarnav .sidebar-link:hover {
    border-left: 3px solid #e7211c;
    color: #e7211c !important;
}

/* Quota Stat Card */
.quota-banner {
    background: linear-gradient(135deg, #ffffff 0%, #fbfbfc 100%);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px 24px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
}

.quota-badge-pill {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 6px 14px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
}

.quota-badge-pill.warning {
    background: #fffbeb;
    border-color: #fde68a;
    color: #92400e;
}

.quota-badge-pill.danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #991b1b;
}

/* Campaign Filter Tabs */
.campaign-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.campaign-card-btn {
    flex: 1 1 calc(20% - 10px);
    min-width: 175px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.campaign-card-btn:hover {
    border-color: #b02c25;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(176, 44, 37, 0.08);
}

.campaign-card-btn.active {
    background: #fff;
    border: 2px solid #b02c25;
    box-shadow: 0 6px 18px rgba(176, 44, 37, 0.14);
}

.campaign-card-btn.active::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #b02c25;
}

.campaign-icon-wrap {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    margin-bottom: 10px;
}

/* Search input */
.search-input {
    border-radius: 8px;
    border: 1px solid #ced4da;
    padding: 9px 12px;
    font-size: 14px;
}

/* Donor list */
.donor-list {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    max-height: 400px;
    overflow-y: auto;
    padding: 6px;
    background: #fff;
}

/* Donor row */
.donor-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13.5px;
    margin-bottom: 4px;
    border: 1px solid transparent;
    transition: background-color 0.15s ease;
}

.donor-item:hover {
    background: #fff5f5;
    border-color: #fecaca;
}

.donor-item.selected {
    background: #fdf2f2;
    border-color: #f87171;
}

.donor-item input {
    margin-right: 12px;
    cursor: pointer;
    width: 17px;
    height: 17px;
}

.donor-name {
    font-weight: 600;
    color: #1e293b;
}

.donor-phone {
    font-size: 12px;
    color: #64748b;
}

/* Select all bar */
.select-all-bar {
    font-weight: 600;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 12px;
    margin-bottom: 6px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
    border-radius: 8px;
}

/* Selected donors box */
.selected-box {
    overflow-y: auto;
    border: 1px dashed #cbd5e1;
    padding: 12px;
    border-radius: 10px;
    background: #f8fafc;
    min-height: 120px;
    max-height: 190px;
}

/* Donor chip */
.donor-chip {
    display: inline-flex;
    align-items: center;
    background: #b02c25;
    color: #fff;
    padding: 4px 10px;
    border-radius: 16px;
    font-size: 12px;
    margin: 3px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.donor-chip i {
    margin-left: 6px;
    cursor: pointer;
    opacity: .85;
}

.donor-chip i:hover {
    opacity: 1;
}

/* Template tag pill */
.tag-pill {
    display: inline-block;
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 2px 8px;
    font-size: 11.5px;
    font-weight: 600;
    margin: 2px 4px 2px 0;
    cursor: pointer;
    transition: all 0.15s ease;
}

.tag-pill:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Preview Box */
.preview-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    position: relative;
    background-image: radial-gradient(#f1f5f9 1px, transparent 0);
    background-size: 16px 16px;
}

.whatsapp-bubble {
    background: #dcf8c6;
    border-radius: 12px 12px 2px 12px;
    padding: 12px 14px;
    font-size: 13.5px;
    color: #111b21;
    line-height: 1.5;
    white-space: pre-line;
    box-shadow: 0 1px 2px rgba(0,0,0,0.12);
    position: relative;
}
</style>

<body>
<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            {{-- 1. Quota / Allocated Messages Header Card --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="quota-banner">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div class="mr-3 mb-2 mb-md-0">
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge badge-danger text-white px-3 py-1 mr-2" style="font-size: 11px; letter-spacing: 0.5px; border-radius: 30px;">
                                        <i class="fa fa-hospital-alt mr-1"></i> {{ $bankName }}
                                    </span>
                                    <span class="text-muted" style="font-size: 12px;">WhatsApp Messaging Gateway</span>
                                </div>
                                <h4 class="font-weight-bold mb-1" style="color: #0f172a;">Donor WhatsApp Campaigns</h4>
                                <p class="text-muted mb-0" style="font-size: 13px;">
                                    Select pre-verified campaign filters or compose customized WhatsApp broadcasts to voluntary donors.
                                </p>
                            </div>

                            <div class="d-flex align-items-center flex-wrap">
                                @if(!$isAdmin)
                                    <div class="quota-badge-box shadow-sm" style="height: 38px; min-height: 38px; max-height: 38px; min-width: 150px; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; padding: 0 20px; background-color: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 50px; font-size: 13.5px; font-weight: 600; color: #334155; line-height: 1; margin: 0 10px 0 0; vertical-align: middle;">
                                        <i class="fa fa-envelope text-success mr-2" style="font-size: 15px; line-height: 1;"></i>
                                        <span style="line-height: 1; display: inline-flex; align-items: center;">Quota:&nbsp;<strong id="allocatedQuotaDisplay" class="{{ $currentQuota > 0 ? 'text-success' : 'text-danger' }}" style="font-size: 15px; font-weight: 800; line-height: 1;">{{ $currentQuota }}</strong>&nbsp;msgs</span>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary shadow-sm font-weight-bold" data-toggle="modal" data-target="#rechargeModal" style="height: 38px; min-height: 38px; max-height: 38px; min-width: 175px; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; padding: 0 20px; border: 1.5px solid #007bff; border-radius: 50px; font-size: 13.5px; line-height: 1; margin: 0; vertical-align: middle;">
                                        <i class="fa fa-plus-circle mr-2" style="font-size: 15px; line-height: 1;"></i>
                                        <span style="line-height: 1;">Request Recharge</span>
                                    </button>
                                @else
                                    <div class="quota-badge-box shadow-sm" style="height: 38px; min-height: 38px; max-height: 38px; min-width: 175px; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; padding: 0 20px; background-color: #f0fdf4; border: 1.5px solid #86efac; border-radius: 50px; font-size: 13.5px; font-weight: 600; color: #166534; line-height: 1; margin: 0; vertical-align: middle;">
                                        <i class="fa fa-infinity text-success mr-2" style="font-size: 16px; line-height: 1;"></i>
                                        <span style="line-height: 1; display: inline-flex; align-items: center;">Quota:&nbsp;<strong class="text-success" style="font-size: 15px; font-weight: 800; line-height: 1;">Unlimited</strong>&nbsp;(Super Admin)</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Campaign Filter Selectors --}}
            <div class="row mb-2">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 12px; letter-spacing: 0.6px;">
                            <i class="fa fa-filter me-1"></i> Select WhatsApp Filter / Campaign Type
                        </span>
                        <span class="text-muted" style="font-size: 12px;">Click a filter to load its template and auto-select matching donors</span>
                    </div>

                    <div class="campaign-nav">
                        {{-- Thank You Certificate --}}
                        <div class="campaign-card-btn active" data-type="thankyou_cert">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="campaign-icon-wrap" style="background:#fee2e2; color:#b02c25;">
                                    <i class="fa fa-certificate"></i>
                                </div>
                                <span class="badge rounded-pill bg-light text-dark border">{{ $countThankYouCert }}</span>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 13.5px;">Thank You Donor</h6>
                            <small class="text-muted d-block" style="font-size: 11.5px; line-height: 1.3;">With attached Donation Certificate</small>
                        </div>

                        {{-- Thank You BG, Test & Cert --}}
                        <div class="campaign-card-btn" data-type="thankyou_bg_test_cert">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="campaign-icon-wrap" style="background:#e0f2fe; color:#0284c7;">
                                    <i class="fa fa-file-medical"></i>
                                </div>
                                <span class="badge rounded-pill bg-light text-dark border">{{ $countThankYouTestCert }}</span>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 13.5px;">Thank You Donor</h6>
                            <small class="text-muted d-block" style="font-size: 11.5px; line-height: 1.3;">With BG, Test Report & Certificate</small>
                        </div>

                        {{-- Birthday --}}
                        <div class="campaign-card-btn" data-type="birthday">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="campaign-icon-wrap" style="background:#fef3c7; color:#d97706;">
                                    <i class="fa fa-birthday-cake"></i>
                                </div>
                                <div>
                                    @if($countBirthdayToday > 0)
                                    <span class="badge bg-danger rounded-pill">{{ $countBirthdayToday }} Today</span>
                                    @else
                                    <span class="badge rounded-pill bg-light text-dark border">{{ $countBirthdayMonth }} Month</span>
                                    @endif
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 13.5px;">Donor Birthday</h6>
                            <small class="text-muted d-block" style="font-size: 11.5px; line-height: 1.3;">Wishes & donation celebratory call</small>
                        </div>

                        {{-- Eligible Blood Donor --}}
                        <div class="campaign-card-btn" data-type="eligible">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="campaign-icon-wrap" style="background:#dcfce7; color:#16a34a;">
                                    <i class="fa fa-user-check"></i>
                                </div>
                                <span class="badge rounded-pill bg-light text-dark border">{{ $countEligible }}</span>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 13.5px;">Eligible Donor</h6>
                            <small class="text-muted d-block" style="font-size: 11.5px; line-height: 1.3;">Completed 90+ days since donation</small>
                        </div>

                        {{-- Custom --}}
                        <div class="campaign-card-btn" data-type="custom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="campaign-icon-wrap" style="background:#f3e8ff; color:#9333ea;">
                                    <i class="fa fa-pen"></i>
                                </div>
                                <span class="badge rounded-pill bg-light text-dark border">{{ $countAll }}</span>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 13.5px;">Custom Message</h6>
                            <small class="text-muted d-block" style="font-size: 11.5px; line-height: 1.3;">Compose custom announcement</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Form Workspace --}}
            <form action="{{ route('whatsapp.send', ['company' => $company]) }}" method="POST" enctype="multipart/form-data" id="whatsappForm">
                @csrf
                <input type="hidden" name="campaign_type" id="campaignTypeInput" value="thankyou_cert">
                <input type="hidden" name="mobiles" id="mobilesInput">

                <div class="row">
                    {{-- Left Column: Donor Selection & Filtering --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0 text-dark">
                                        <i class="fa fa-users text-danger me-2"></i>Select Recipients
                                    </h5>
                                    <span class="badge bg-light text-secondary border px-3 py-1">
                                        Showing: <strong id="visibleDonorCount" class="text-dark">{{ $donors->count() }}</strong>
                                    </span>
                                </div>

                                {{-- Sub Filters --}}
                                <div class="row g-2 mb-3">
                                    <div class="col-sm-4">
                                        <label style="font-size:12px; font-weight:600; color:#64748b;">Blood Group</label>
                                        <select id="filterBloodGroup" class="form-select form-control form-control-sm shadow-none mt-1">
                                            <option value="">All Groups</option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size:12px; font-weight:600; color:#64748b;">Gender</label>
                                        <select id="filterGender" class="form-select form-control form-control-sm shadow-none mt-1">
                                            <option value="">All Genders</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-4" id="birthdayScopeContainer" style="display:none;">
                                        <label style="font-size:12px; font-weight:600; color:#64748b;">Birthday Scope</label>
                                        <select id="filterBirthdayScope" class="form-select form-control form-control-sm shadow-none mt-1">
                                            <option value="today">Birthday Today ({{ $countBirthdayToday }})</option>
                                            <option value="month">Birthday This Month ({{ $countBirthdayMonth }})</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Search Input --}}
                                <div class="position-relative mb-2">
                                    <input type="text"
                                           id="searchDonor"
                                           class="form-control search-input"
                                           placeholder="Search by donor name, phone, or ID...">
                                </div>

                                {{-- Select All Bar --}}
                                <div class="select-all-bar">
                                    <div class="form-check m-0 d-flex align-items-center">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                        <label class="form-check-label ms-2 text-dark" for="selectAll" style="cursor:pointer; font-size: 13.5px;">
                                            Select All Filtered Donors
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-link btn-sm text-decoration-none text-danger p-0" id="clearSelectionBtn">
                                        Clear Selection
                                    </button>
                                </div>

                                {{-- Scrollable Donor List --}}
                                <div class="donor-list" id="donorListContainer">
                                    @forelse($donors as $donor)
                                        @php
                                            $searchString = strtolower($donor->name . ' ' . $donor->mobile . ' ' . ($donor->unique_number ?? '') . ' ' . ($donor->blood_group ?? ''));
                                        @endphp
                                        <div class="donor-item"
                                             data-id="{{ $donor->id }}"
                                             data-mobile="{{ $donor->mobile }}"
                                             data-name="{{ $donor->name }}"
                                             data-search="{{ $searchString }}"
                                             data-bg="{{ $donor->blood_group }}"
                                             data-gender="{{ $donor->gender }}"
                                             data-has-cert="{{ $donor->has_certificate ? '1' : '0' }}"
                                             data-has-tests="{{ $donor->has_test_reports ? '1' : '0' }}"
                                             data-is-birthday-today="{{ $donor->is_birthday_today ? '1' : '0' }}"
                                             data-is-birthday-month="{{ $donor->is_birthday_month ? '1' : '0' }}"
                                             data-is-eligible="{{ $donor->is_eligible ? '1' : '0' }}"
                                             data-days="{{ $donor->days_since_donation }}">
                                            
                                            <input type="checkbox"
                                                   class="donor-checkbox mt-1 align-self-start"
                                                   value="{{ $donor->mobile }}"
                                                   data-name="{{ $donor->name }}"
                                                   data-bg="{{ $donor->blood_group }}"
                                                   data-days="{{ $donor->days_since_donation }}">

                                            <div class="ms-1 w-100">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="donor-name">{{ $donor->name }}</span>
                                                    @if($donor->blood_group)
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0" style="font-size:11px;">
                                                            {{ $donor->blood_group }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                                    <span class="donor-phone">
                                                        <i class="fa fa-phone-alt me-1 text-muted"></i>{{ $donor->mobile }}
                                                    </span>

                                                    @if($donor->is_birthday_today)
                                                        <span class="badge bg-warning text-dark rounded-pill" style="font-size: 10px;">
                                                            🎂 Birthday Today!
                                                        </span>
                                                    @endif

                                                    @if($donor->is_eligible)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 10px;">
                                                            Eligible ({{ $donor->days_since_donation }} days)
                                                        </span>
                                                    @elseif($donor->days_since_donation < 90)
                                                        <span class="badge bg-light text-muted border rounded-pill" style="font-size: 10px;">
                                                            {{ $donor->days_since_donation }}d since donation
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-4 text-muted">
                                            <i class="fa fa-users-slash fa-2x mb-2 text-secondary opacity-50"></i>
                                            <p class="mb-0">No voluntary donors registered yet.</p>
                                        </div>
                                    @endforelse
                                </div>

                                {{-- Selected Chips Box --}}
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="fw-semibold text-muted" style="font-size: 12px;">Selected Recipients (<span id="donorCount">0</span>):</label>
                                        <span class="text-muted" style="font-size: 11px;" id="quotaDeductionHint">Will deduct 0 messages from quota</span>
                                    </div>
                                    <div id="selectedDonors" class="selected-box">
                                        <em class="text-muted" style="font-size:13px;">No donors selected yet. Choose donors or click 'Select All'.</em>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Message Composer & Live Preview --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0 text-dark">
                                        <i class="fa fa-envelope-open-text text-danger me-2"></i>Compose Message
                                    </h5>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" id="activeCampaignBadge">
                                        Thank You with Certificate
                                    </span>
                                </div>

                                {{-- Dynamic Tags Guide --}}
                                <div class="p-2 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                    <small class="text-muted d-block fw-semibold mb-1" style="font-size: 11px;">
                                        DYNAMIC PERSONALIZATION TAGS (Click to insert):
                                    </small>
                                    <div>
                                        <span class="tag-pill" onclick="insertTag('&lt;Donor Name&gt;')">&lt;Donor Name&gt;</span>
                                        <span class="tag-pill" onclick="insertTag('@{{Donor Name}}')">&#123;&#123;Donor Name&#125;&#125;</span>
                                        <span class="tag-pill" onclick="insertTag('&lt;Blood bank name&gt;')">&lt;Blood bank name&gt;</span>
                                        <span class="tag-pill" onclick="insertTag('@{{X}}')">&#123;&#123;X&#125;&#125; (Days)</span>
                                    </div>
                                </div>

                                {{-- Message Textarea --}}
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="fw-semibold text-muted" style="font-size: 12.5px;">
                                            WhatsApp Message Text <span class="text-danger">*</span>
                                        </label>
                                        <small class="text-muted" id="charCounter">0 characters</small>
                                    </div>
                                    <textarea name="message"
                                              id="messageTextarea"
                                              class="form-control border shadow-sm rounded-3 p-3"
                                              rows="7"
                                              style="resize: none; font-size: 13.5px; line-height: 1.55;"
                                              required>{{ $templates['thankyou_cert']['text'] }}</textarea>
                                </div>

                                {{-- Optional Media Attachment --}}
                                <div class="mb-3">
                                    <label class="fw-semibold text-muted" style="font-size: 12.5px;">
                                        Attach Media / Certificate Image <small class="text-muted">(Optional)</small>
                                    </label>
                                    <div class="position-relative text-center bg-white rounded-3 overflow-hidden p-3" 
                                         style="border: 1px dashed #cbd5e1; min-height: 95px; display: flex; align-items: center; justify-content: center;"
                                         id="imageUploadBox">
                                        <input type="file" name="image" id="whatsappImage" class="position-absolute w-100 h-100" 
                                               style="opacity: 0; cursor: pointer; top: 0; left: 0; z-index: 10;" accept="image/*">
                                        <div id="uploadPlaceholder">
                                            <i class="fa fa-cloud-upload-alt text-secondary mb-1" style="font-size: 1.5rem; opacity: 0.7;"></i>
                                            <p class="mb-0 text-secondary" style="font-size: 12px; font-weight: 500;">
                                                Click or drag photo / certificate banner here (JPG, PNG)
                                            </p>
                                        </div>
                                        <img id="imagePreview" src="#" alt="Preview" class="img-fluid d-none" style="max-height: 110px; object-fit: contain; z-index: 1;">
                                    </div>
                                    <div class="text-end mt-1 d-none" id="removeImageBtnContainer">
                                        <button type="button" class="btn btn-link btn-sm text-danger p-0" id="removeImageBtn" style="font-size: 11px;">
                                            <i class="fa fa-trash-alt me-1"></i>Remove attached file
                                        </button>
                                    </div>
                                </div>

                                {{-- Real-Time WhatsApp Preview --}}
                                <div class="preview-card mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                                            <i class="fab fa-whatsapp text-success me-1"></i> LIVE WHATSAPP PREVIEW (SAMPLE DONOR)
                                        </span>
                                        <span class="badge bg-light text-dark border" style="font-size: 10px;">Personalized Sample</span>
                                    </div>
                                    <div class="whatsapp-bubble" id="previewBubble">
                                        Loading preview...
                                    </div>
                                </div>

                                {{-- Action Button --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ url()->previous() }}" class="btn btn-light px-4 text-secondary border shadow-sm" style="border-radius: 50px; font-weight: 600; padding: 9px 24px;">
                                        <i class="fa fa-arrow-left mr-1"></i> Back
                                    </a>

                                    <div>
                                        <button type="submit" class="btn btn-danger px-4 shadow-sm" id="sendBtn" style="background:#b02c25; border-color:#b02c25; border-radius: 50px; font-weight: 600; padding: 10px 28px;"
                                                {{ !$isAdmin && $currentQuota <= 0 ? 'disabled' : '' }}>
                                            <i class="fa fa-paper-plane mr-2"></i> Send WhatsApp Broadcast
                                        </button>
                                    </div>
                                </div>

                                @if(!$isAdmin)
                                <div class="text-danger text-end mt-2 fw-semibold d-none" id="quotaWarning">
                                    <i class="fa fa-exclamation-circle me-1"></i> Not enough quota! Selected recipients exceed remaining balance.
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Recharge Modal --}}
            @if(!$isAdmin)
            <div class="modal fade" id="rechargeModal" tabindex="-1" aria-labelledby="rechargeModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="rechargeModalLabel">Request WhatsApp Recharge</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('whatsapp.recharge.request', ['company' => $company]) }}" method="POST">
                            @csrf
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Requested Message Credits</label>
                                    <input type="number" name="requested_quota" class="form-control" min="1" max="100000" required placeholder="e.g. 500">
                                </div>
                                <div class="alert alert-light border text-muted p-3 rounded-3" style="font-size: 13px;">
                                    <i class="fa fa-info-circle text-primary me-1"></i>
                                    Your request will be submitted to Super Admin for approval. Messages will be added immediately once approved.
                                </div>
                            </div>
                            <div class="modal-footer d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary px-4 shadow-sm" data-dismiss="modal" style="border-radius: 50px; font-weight: 600; padding: 8px 24px;">Cancel</button>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius: 50px; font-weight: 600; padding: 8px 24px;">
                                    <i class="fa fa-paper-plane mr-1"></i> Submit Recharge Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <x-footer />
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Templates data from backend
const templates = @json($templates);
const userQuota = {{ $isAdmin ? 99999999 : $currentQuota }};
const bankName = "{{ addslashes($bankName) }}";

const selectedBox        = document.getElementById('selectedDonors');
const mobilesInput       = document.getElementById('mobilesInput');
const donorCount         = document.getElementById('donorCount');
const searchInput        = document.getElementById('searchDonor');
const selectAll          = document.getElementById('selectAll');
const clearSelectionBtn  = document.getElementById('clearSelectionBtn');
const sendBtn            = document.getElementById('sendBtn');
const quotaWarning       = document.getElementById('quotaWarning');
const quotaHint          = document.getElementById('quotaDeductionHint');
const messageTextarea    = document.getElementById('messageTextarea');
const charCounter        = document.getElementById('charCounter');
const previewBubble      = document.getElementById('previewBubble');
const campaignTypeInput  = document.getElementById('campaignTypeInput');
const activeBadge        = document.getElementById('activeCampaignBadge');
const visibleCountElem   = document.getElementById('visibleDonorCount');

const filterBg           = document.getElementById('filterBloodGroup');
const filterGender       = document.getElementById('filterGender');
const filterBirthdayScope= document.getElementById('filterBirthdayScope');
const bdayScopeWrap      = document.getElementById('birthdayScopeContainer');

let selectedMobiles = new Map(); // mobile => { name, bg, days }
let currentCampaign = 'thankyou_cert';

/* 1. Insert Dynamic Tag into Textarea */
function insertTag(tag) {
    const start = messageTextarea.selectionStart;
    const end = messageTextarea.selectionEnd;
    const text = messageTextarea.value;
    messageTextarea.value = text.substring(0, start) + tag + text.substring(end);
    messageTextarea.focus();
    messageTextarea.selectionStart = messageTextarea.selectionEnd = start + tag.length;
    updatePreview();
}

/* 2. Update Live Preview */
function updatePreview() {
    let raw = messageTextarea.value;
    charCounter.textContent = `${raw.length} characters`;

    // Take first selected donor or fallback sample
    let sampleName = "Rahul Sharma";
    let sampleDays = "98";

    if (selectedMobiles.size > 0) {
        const first = selectedMobiles.values().next().value;
        if (first && first.name) sampleName = first.name;
        if (first && first.days) sampleDays = first.days;
    }

    let rendered = raw
        .replace(/<Donor Name>/g, sampleName)
        .replace(/@{{Donor Name}}/g, sampleName)
        .replace(/{Donor Name}/g, sampleName)
        .replace(/@{{1}}/g, sampleName)
        .replace(/<Blood bank name>/g, bankName)
        .replace(/<Blood Bank Name>/g, bankName)
        .replace(/Blood bank Name/g, bankName)
        .replace(/Blood Bank Name/g, bankName)
        .replace(/@{{X}}/g, sampleDays)
        .replace(/{X}/g, sampleDays);

    previewBubble.textContent = rendered || "(Type your message to see live preview)";
}

messageTextarea.addEventListener('input', updatePreview);

/* 3. Campaign Type Switcher */
document.querySelectorAll('.campaign-card-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.campaign-card-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        currentCampaign = this.dataset.type;
        campaignTypeInput.value = currentCampaign;

        // Set message template
        if (templates[currentCampaign]) {
            messageTextarea.value = templates[currentCampaign].text;
            activeBadge.textContent = templates[currentCampaign].name;
        }

        // Show/hide birthday scope filter
        bdayScopeWrap.style.display = currentCampaign === 'birthday' ? 'block' : 'none';

        // Filter list and update preview
        filterDonors();
        updatePreview();
    });
});

/* 4. Selection Management */
function addDonor(mobile, name, bg, days) {
    if (selectedMobiles.has(mobile)) return;

    selectedMobiles.set(mobile, { name, bg, days });

    const chip = document.createElement('span');
    chip.className = 'donor-chip';
    chip.dataset.mobile = mobile;
    chip.innerHTML = `${name} (${mobile}) <i class="fa fa-times"></i>`;

    chip.querySelector('i').onclick = (e) => {
        e.stopPropagation();
        const cb = document.querySelector(`.donor-checkbox[value="${mobile}"]`);
        if (cb) cb.checked = false;
        const row = document.querySelector(`.donor-item[data-mobile="${mobile}"]`);
        if (row) row.classList.remove('selected');
        removeDonor(mobile);
        updateState();
    };

    if (selectedBox.querySelector('em')) selectedBox.innerHTML = '';
    selectedBox.appendChild(chip);
}

function removeDonor(mobile) {
    selectedMobiles.delete(mobile);
    document.querySelector(`.donor-chip[data-mobile="${mobile}"]`)?.remove();
}

function updateState() {
    mobilesInput.value = JSON.stringify([...selectedMobiles.keys()]);
    donorCount.textContent = selectedMobiles.size;

    if (selectedMobiles.size === 0) {
        selectedBox.innerHTML = '<em class="text-muted" style="font-size:13px;">No donors selected yet. Choose donors or click \'Select All\'.</em>';
        if (quotaHint) quotaHint.textContent = "Will deduct 0 messages from quota";
    } else {
        if (quotaHint) quotaHint.textContent = `Will deduct ${selectedMobiles.size} messages from quota`;
    }

    // Quota warning & button disable
    if (selectedMobiles.size > userQuota) {
        sendBtn.disabled = true;
        if (quotaWarning) quotaWarning.classList.remove('d-none');
    } else {
        if (userQuota > 0 || {{ $isAdmin ? 'true' : 'false' }}) {
            sendBtn.disabled = false;
        }
        if (quotaWarning) quotaWarning.classList.add('d-none');
    }

    updatePreview();
}

/* Checkbox change */
document.querySelectorAll('.donor-checkbox').forEach(cb => {
    cb.addEventListener('change', function () {
        const row = this.closest('.donor-item');
        if (this.checked) {
            row.classList.add('selected');
            addDonor(this.value, this.dataset.name, this.dataset.bg, this.dataset.days);
        } else {
            row.classList.remove('selected');
            removeDonor(this.value);
        }
        updateState();
    });
});

/* Click row toggles checkbox */
document.querySelectorAll('.donor-item').forEach(item => {
    item.addEventListener('click', function(e) {
        if (e.target.tagName === 'INPUT') return;
        const cb = this.querySelector('.donor-checkbox');
        cb.checked = !cb.checked;
        if (cb.checked) {
            this.classList.add('selected');
            addDonor(cb.value, cb.dataset.name, cb.dataset.bg, cb.dataset.days);
        } else {
            this.classList.remove('selected');
            removeDonor(cb.value);
        }
        updateState();
    });
});

/* Select All Filtered */
selectAll.addEventListener('change', function () {
    const isChecked = this.checked;
    document.querySelectorAll('.donor-item').forEach(item => {
        if (item.style.display !== 'none') {
            const cb = item.querySelector('.donor-checkbox');
            cb.checked = isChecked;
            if (isChecked) {
                item.classList.add('selected');
                addDonor(cb.value, cb.dataset.name, cb.dataset.bg, cb.dataset.days);
            } else {
                item.classList.remove('selected');
                removeDonor(cb.value);
            }
        }
    });
    updateState();
});

/* Clear Selection */
clearSelectionBtn.addEventListener('click', function() {
    selectedMobiles.clear();
    document.querySelectorAll('.donor-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.donor-item').forEach(row => row.classList.remove('selected'));
    selectAll.checked = false;
    updateState();
});

/* 5. Filtering Logic */
function normalizeBloodGroup(bgStr) {
    if (!bgStr) return '';
    bgStr = bgStr.replace(/\s+/g, ' ').trim().toUpperCase();
    bgStr = bgStr.replace('RH POSITIVE', '+').replace('RH NEGATIVE', '-');
    bgStr = bgStr.replace('VE', '');
    bgStr = bgStr.replace(/\s+/g, '');
    return bgStr;
}

function filterDonors() {
    const searchValue = searchInput.value.toLowerCase().trim();
    const bgValue = filterBg.value;
    const genderValue = filterGender.value;
    const bdayScope = filterBirthdayScope ? filterBirthdayScope.value : 'today';

    let visibleCount = 0;

    document.querySelectorAll('.donor-item').forEach(item => {
        let show = true;

        // Campaign match
        if (currentCampaign === 'thankyou_cert') {
            if (item.dataset.hasCert !== '1') show = false;
        } else if (currentCampaign === 'thankyou_bg_test_cert') {
            if (item.dataset.hasTests !== '1') show = false;
        } else if (currentCampaign === 'birthday') {
            if (bdayScope === 'today') {
                if (item.dataset.isBirthdayToday !== '1') show = false;
            } else {
                if (item.dataset.isBirthdayMonth !== '1') show = false;
            }
        } else if (currentCampaign === 'eligible') {
            if (item.dataset.isEligible !== '1') show = false;
        }

        // Search text
        if (show && searchValue && !item.dataset.search.includes(searchValue)) {
            show = false;
        }

        // Blood Group
        if (show && bgValue) {
            const itemBg = normalizeBloodGroup(item.dataset.bg);
            if (itemBg !== bgValue) show = false;
        }

        // Gender
        if (show && genderValue && item.dataset.gender !== genderValue) {
            show = false;
        }

        item.style.display = show ? 'flex' : 'none';
        if (show) visibleCount++;
    });

    visibleCountElem.textContent = visibleCount;
}

searchInput.addEventListener('input', filterDonors);
filterBg.addEventListener('change', filterDonors);
filterGender.addEventListener('change', filterDonors);
if (filterBirthdayScope) {
    filterBirthdayScope.addEventListener('change', filterDonors);
}

/* 6. Image Upload Handling */
const imageInput = document.getElementById('whatsappImage');
const imagePreview = document.getElementById('imagePreview');
const uploadPlaceholder = document.getElementById('uploadPlaceholder');
const removeImageBtnContainer = document.getElementById('removeImageBtnContainer');
const removeImageBtn = document.getElementById('removeImageBtn');

imageInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            imagePreview.classList.remove('d-none');
            uploadPlaceholder.classList.add('d-none');
            removeImageBtnContainer.classList.remove('d-none');
        };
        reader.readAsDataURL(this.files[0]);
    } else {
        resetImagePreview();
    }
});

removeImageBtn.addEventListener('click', function() {
    imageInput.value = '';
    resetImagePreview();
});

function resetImagePreview() {
    imagePreview.src = "#";
    imagePreview.classList.add('d-none');
    uploadPlaceholder.classList.remove('d-none');
    removeImageBtnContainer.classList.add('d-none');
}

/* 7. Form Submission Validation */
document.getElementById('whatsappForm').addEventListener('submit', function(e) {
    if (selectedMobiles.size === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'No Recipients Selected',
            text: 'Please select at least one donor to send the WhatsApp broadcast.',
            confirmButtonColor: '#b02c25'
        });
        return;
    }

    if (userQuota < selectedMobiles.size && !{{ $isAdmin ? 'true' : 'false' }}) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Insufficient Quota',
            text: `You have selected ${selectedMobiles.size} donors, but only ${userQuota} WhatsApp messages remaining in your quota. Please request a recharge.`,
            confirmButtonColor: '#b02c25'
        });
        return;
    }

    // Confirmation dialog before sending
    e.preventDefault();
    Swal.fire({
        title: 'Confirm Broadcast',
        html: `Are you sure you want to send this WhatsApp message to <b>${selectedMobiles.size}</b> selected donor(s)?<br><small class="text-muted">This will consume ${selectedMobiles.size} credits from your quota balance.</small>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#b02c25',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fa fa-paper-plane me-1"></i> Yes, Send Now!'
    }).then((result) => {
        if (result.isConfirmed) {
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Sending...';
            document.getElementById('whatsappForm').submit();
        }
    });
});

// Initialize on page load
filterDonors();
updatePreview();
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Broadcast Sent',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{!! session('error') !!}",
        confirmButtonColor: '#d33',
    });
</script>
@endif

</body>
