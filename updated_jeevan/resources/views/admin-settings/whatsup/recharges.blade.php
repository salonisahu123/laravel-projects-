@php
$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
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

/* Modern Card & Container */
.modern-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}

.modern-card-header {
    padding: 22px 28px 18px 28px;
    border-bottom: 1px solid #f1f5f9;
}

/* Modern Table Aesthetics - Overrides Harsh Theme Defaults */
.modern-table {
    margin-bottom: 0;
    width: 100%;
}

.modern-table thead th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.7px !important;
    padding: 14px 20px !important;
    border-top: none !important;
    border-bottom: 2px solid #e2e8f0 !important;
    white-space: nowrap;
}

.modern-table tbody td {
    padding: 14px 20px !important;
    vertical-align: middle !important;
    border-top: 1px solid #f1f5f9 !important;
    font-size: 13.5px;
    color: #1e293b;
}

.modern-table tbody tr {
    transition: background-color 0.15s ease;
}

.modern-table tbody tr:hover {
    background-color: #f8fafc !important;
}

/* Circular / Pill Shaped Buttons */
.btn-pill {
    border-radius: 50px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    line-height: 1;
}

.btn-pill-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    padding: 10px 24px;
    font-size: 13.5px;
}

.btn-pill-primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af) !important;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    transform: translateY(-1px);
    color: #ffffff !important;
}

/* Exact same dimensions for Approve & Reject buttons */
.btn-pill-approve,
.btn-pill-reject {
    width: 95px !important;
    min-width: 95px !important;
    max-width: 95px !important;
    height: 32px !important;
    font-size: 12.5px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
}

.btn-pill-approve {
    background: #10b981 !important;
    border: 1px solid #10b981 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.25);
}

.btn-pill-approve:hover {
    background: #059669 !important;
    border-color: #059669 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.35);
}

.btn-pill-reject {
    background: #ffffff !important;
    border: 1.5px solid #ef4444 !important;
    color: #dc2626 !important;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.1);
}

.btn-pill-reject:hover {
    background: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.25);
}

.btn-pill-permissions {
    background: #ffffff !important;
    border: 1.5px solid #3b82f6 !important;
    color: #2563eb !important;
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.12);
    min-width: 175px;
    height: 32px;
    font-size: 12.5px;
    padding: 0 16px;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.btn-pill-permissions:hover {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.btn-pill-secondary {
    background: #f1f5f9 !important;
    border: 1px solid #cbd5e1 !important;
    color: #475569 !important;
    padding: 9px 24px;
    font-size: 13.5px;
}

.btn-pill-secondary:hover {
    background: #e2e8f0 !important;
    color: #1e293b !important;
}

/* Status & Quota Pill Badges with FIXED IDENTICAL SIZES */
.badge-pill-soft {
    border-radius: 50px !important;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    text-align: center;
    box-sizing: border-box;
    white-space: nowrap;
    width: 110px !important;
    min-width: 110px !important;
    max-width: 110px !important;
    height: 32px !important;
    padding: 0 !important;
}

/* Access Status Badges (Access Granted / Access Denied) */
.badge-pill-access {
    border-radius: 50px !important;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    text-align: center;
    box-sizing: border-box;
    white-space: nowrap;
    width: 140px !important;
    min-width: 140px !important;
    max-width: 140px !important;
    height: 32px !important;
    padding: 0 !important;
}

.badge-soft-success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.badge-soft-warning {
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #fde68a;
}

.badge-soft-danger {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

/* Fixed size for all quota badges regardless of count */
.badge-soft-quota {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    font-weight: 700;
    font-size: 12.5px;
    border-radius: 50px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    box-sizing: border-box;
    white-space: nowrap;
    line-height: 1;
    width: 105px !important;
    min-width: 105px !important;
    max-width: 105px !important;
    height: 32px !important;
    padding: 0 !important;
}

/* Modal Polish */
.modal-content {
    border-radius: 18px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    overflow: hidden;
}

.modal-header {
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 18px 24px !important;
    background: #ffffff;
}

.modal-footer {
    border-top: 1px solid #f1f5f9 !important;
    padding: 16px 24px !important;
    background: #f8fafc;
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
            
            {{-- 1. WhatsApp Recharge Requests Card --}}
            <div class="row">
                <div class="col-12">
                    <div class="modern-card">
                        <div class="modern-card-header d-flex flex-wrap justify-content-between align-items-center">
                            <div class="mb-2 mb-md-0">
                                <div class="d-flex align-items-center mb-1">
                                    <div class="d-inline-flex align-items-center justify-content-center mr-2" style="width: 32px; height: 32px; background: #eff6ff; border-radius: 50%; color: #2563eb;">
                                        <i class="fa fa-bolt" style="font-size: 14px;"></i>
                                    </div>
                                    <h4 class="font-weight-bold mb-0" style="color: #0f172a; font-size: 1.15rem;">WhatsApp Recharge Requests</h4>
                                </div>
                                <p class="text-muted mb-0" style="font-size: 13px;">Review and manage top-up requests submitted by registered blood banks.</p>
                            </div>
                            <div>
                                <button type="button" class="btn btn-pill btn-pill-primary shadow-sm" data-toggle="modal" data-target="#manualRechargeModal">
                                    <i class="fa fa-plus-circle mr-2" style="font-size: 15px;"></i> Add Manual Recharge
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Blood Bank</th>
                                        <th class="text-center">Requested Quota</th>
                                        <th class="text-center">Status</th>
                                        <th>Date</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recharges as $recharge)
                                        <tr>
                                            <td class="font-weight-bold" style="color: #1e293b;">
                                                <i class="fa fa-hospital mr-2 text-danger"></i>
                                                {{ $recharge->user->blood_bank_name ?? 'Unknown' }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge-soft-quota">
                                                    <i class="fa fa-envelope mr-1" style="font-size: 11px;"></i>
                                                    {{ $recharge->requested_quota }} msgs
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($recharge->status === 'pending')
                                                    <span class="badge-pill-soft badge-soft-warning">
                                                        <i class="fa fa-clock mr-1"></i> Pending
                                                    </span>
                                                @elseif($recharge->status === 'approved')
                                                    <span class="badge-pill-soft badge-soft-success">
                                                        <i class="fa fa-check-circle mr-1"></i> Approved
                                                    </span>
                                                @else
                                                    <span class="badge-pill-soft badge-soft-danger">
                                                        <i class="fa fa-times-circle mr-1"></i> Rejected
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-muted" style="font-size: 13px;">
                                                <i class="far fa-calendar-alt mr-1"></i>
                                                {{ $recharge->created_at->format('d M Y, h:i A') }}
                                            </td>
                                            <td class="text-right">
                                                @if($recharge->status === 'pending')
                                                    <div class="d-inline-flex align-items-center">
                                                        <form action="{{ route('whatsapp.recharge.approve', ['company' => $company, 'id' => $recharge->id]) }}" method="POST" class="d-inline mr-2">
                                                            @csrf
                                                            <button type="submit" class="btn btn-pill btn-pill-approve shadow-sm" onclick="return confirm('Approve this recharge request?')">
                                                                <i class="fa fa-check mr-1"></i> Approve
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('whatsapp.recharge.reject', ['company' => $company, 'id' => $recharge->id]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-pill btn-pill-reject shadow-sm" onclick="return confirm('Reject this request?')">
                                                                <i class="fa fa-times mr-1"></i> Reject
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-muted" style="font-size: 12px; font-weight: 500;">
                                                        <i class="fa fa-user-check mr-1 text-muted"></i>
                                                        Processed by {{ $recharge->approver->name ?? 'Admin' }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <i class="fa fa-inbox fa-2x mb-2 d-block text-muted" style="opacity: 0.4;"></i>
                                                No recharge requests found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            {{-- 2. Manage WhatsApp Access Section --}}
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="modern-card">
                        <div class="modern-card-header">
                            <div class="d-flex align-items-center mb-1">
                                <div class="d-inline-flex align-items-center justify-content-center mr-2" style="width: 32px; height: 32px; background: #ecfdf5; border-radius: 50%; color: #059669;">
                                    <i class="fab fa-whatsapp" style="font-size: 16px;"></i>
                                </div>
                                <h4 class="font-weight-bold mb-0" style="color: #0f172a; font-size: 1.15rem;">Manage WhatsApp Access</h4>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 13px;">Control which Blood Banks have permission to use the WhatsApp Messaging feature.</p>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Blood Bank Name</th>
                                        <th class="text-center">Current Status</th>
                                        <th class="text-center">Remaining Quota</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bloodBanks as $bank)
                                        <tr>
                                            <td class="font-weight-bold" style="color: #1e293b;">
                                                <i class="fa fa-hospital mr-2 text-danger"></i>
                                                {{ $bank->blood_bank_name }}
                                            </td>
                                            <td class="text-center">
                                                @if($bank->is_whatsapp_allowed)
                                                    <span class="badge-pill-access badge-soft-success">
                                                        <i class="fa fa-shield-alt mr-1"></i> Access Granted
                                                    </span>
                                                @else
                                                    <span class="badge-pill-access badge-soft-danger">
                                                        <i class="fa fa-ban mr-1"></i> Access Denied
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge-soft-quota">
                                                    <i class="fa fa-envelope mr-1" style="font-size: 11px;"></i>
                                                    {{ $bank->whatsapp_quota ?? 0 }} msgs
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <button type="button" class="btn btn-pill btn-pill-permissions shadow-sm" data-toggle="modal" data-target="#permissionsModal{{ $bank->id }}">
                                                    <i class="fa fa-sliders-h mr-1"></i> Manage Permissions
                                                </button>
                                                
                                                {{-- Permissions Modal --}}
                                                <div class="modal fade" id="permissionsModal{{ $bank->id }}" tabindex="-1" aria-labelledby="permissionsModalLabel{{ $bank->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg text-left">
                                                        <div class="modal-content">
                                                            <div class="modal-header d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <h5 class="modal-title font-weight-bold mb-1" id="permissionsModalLabel{{ $bank->id }}" style="color: #0f172a;">
                                                                        <i class="fab fa-whatsapp text-success mr-2"></i> WhatsApp Permissions: {{ $bank->blood_bank_name }}
                                                                    </h5>
                                                                    <small class="text-muted">Configure message types this blood bank is permitted to send.</small>
                                                                </div>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 24px; outline: none;">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('whatsapp.access.toggle', ['company' => $company, 'id' => $bank->id]) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body p-4" style="background-color: #f8fafc;">
                                                                    
                                                                    <div class="mb-4">
                                                                        <h6 class="font-weight-bold text-uppercase text-muted mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                                                            <i class="fa fa-user mr-2 text-primary"></i>Donor Messages
                                                                        </h6>
                                                                        <div class="list-group shadow-sm border-0 rounded-lg overflow-hidden">
                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Custom Message</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Allow sending manual bulk custom messages.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_custom_msg" value="1" {{ $bank->wa_custom_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>
                                                                            
                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Thank You with Donation Certificate</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Appreciation message with attached blood donation certificate.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_thankyou_msg" value="1" {{ $bank->wa_thankyou_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Thank You with BG, Test Report & Certificate</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Message with Blood Group Report, Blood Test Report, and Donation Certificate.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_thankyou_test_cert_msg" value="1" {{ $bank->wa_thankyou_test_cert_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Blood Donor Birthday</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Auto/manual greetings on donor birthdays with donation call.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_birthday_msg" value="1" {{ $bank->wa_birthday_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Eligible Blood Donor</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Reminder message to donors after 90+ days since last donation.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_eligible_donor_msg" value="1" {{ $bank->wa_eligible_donor_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Validate Message</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Auto-send validation status updates.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_validate_msg" value="1" {{ $bank->wa_validate_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Donor Registration Message</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Auto-send message upon donor registration.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_donor_registration_msg" value="1" {{ $bank->wa_donor_registration_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>
                                                                        </div>
                                                                    </div>

                                                                    <div>
                                                                        <h6 class="font-weight-bold text-uppercase text-muted mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                                                            <i class="fa fa-hospital-o mr-2 text-danger"></i>Patient Messages & Journey
                                                                        </h6>
                                                                        <div class="list-group shadow-sm border-0 rounded-lg overflow-hidden">
                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Patient Invoice (Post-Registration)</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Auto-send invoice & receipt link once patient is registered.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_patient_invoice_msg" value="1" {{ $bank->wa_patient_invoice_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Patient Journey: BGV Stage</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Send Blood Group Validation report card if enabled.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_bgv_msg" value="1" {{ $bank->wa_bgv_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0 border-bottom" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Patient Journey: Blood Issue Report</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Send blood issue report with QR/view link once bags are issued.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_blood_issue_msg" value="1" {{ $bank->wa_blood_issue_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>

                                                                            <label class="list-group-item d-flex justify-content-between align-items-center list-group-item-action border-0" style="cursor: pointer; padding: 0.9rem 1.25rem;">
                                                                                <div>
                                                                                    <h6 class="mb-1 font-weight-bold text-dark" style="font-size: 0.95rem;">Patient Registration Message</h6>
                                                                                    <small class="text-muted d-block" style="font-size: 0.8rem;">Auto-send message upon patient registration / welcome.</small>
                                                                                </div>
                                                                                <div class="form-check m-0 p-0 d-flex align-items-center">
                                                                                    <input class="form-check-input m-0 position-static shadow-none" style="width: 1.4rem; height: 1.4rem; cursor:pointer;" type="checkbox" name="wa_patient_registration_msg" value="1" {{ $bank->wa_patient_registration_msg ? 'checked' : '' }}>
                                                                                </div>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                </div>
                                                                <div class="modal-footer d-flex justify-content-between">
                                                                    <button type="button" class="btn btn-pill btn-pill-secondary shadow-sm" data-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-pill btn-pill-primary shadow-sm">
                                                                        <i class="fa fa-save mr-1"></i> Save Permissions
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-5">
                                                <i class="fa fa-hospital fa-2x mb-2 d-block text-muted" style="opacity: 0.4;"></i>
                                                No blood banks found.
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

        {{-- Manual Recharge Modal --}}
        <div class="modal fade" id="manualRechargeModal" tabindex="-1" aria-labelledby="manualRechargeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="modal-title font-weight-bold mb-0" id="manualRechargeModalLabel" style="color: #0f172a;">
                                <i class="fa fa-bolt text-primary mr-2"></i> Add Manual Recharge
                            </h5>
                            <small class="text-muted">Allocate direct WhatsApp message credits to a blood bank.</small>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 24px; outline: none;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('whatsapp.recharge.manual', ['company' => $company]) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4" style="background-color: #f8fafc;">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold" style="font-size: 13.5px; color: #334155;">Select Blood Bank</label>
                                <select name="blood_bank_id" class="form-control" required style="border-radius: 10px; height: 42px;">
                                    <option value="">-- Choose Blood Bank --</option>
                                    @foreach($bloodBanks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->blood_bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold" style="font-size: 13.5px; color: #334155;">Quota to Add (Messages)</label>
                                <input type="number" name="requested_quota" class="form-control" min="1" max="1000000" required placeholder="e.g. 1000" style="border-radius: 10px; height: 42px;">
                            </div>
                            <div class="alert alert-light border rounded-lg p-3 text-muted mb-0" style="font-size: 12.5px; background: #ffffff;">
                                <i class="fa fa-info-circle text-primary mr-1"></i>
                                This will directly add the requested messages to the selected Blood Bank's balance and mark it as an approved request in the ledger.
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-pill btn-pill-secondary shadow-sm" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-pill btn-pill-primary shadow-sm">
                                <i class="fa fa-plus-circle mr-1"></i> Add Quota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <x-footer />
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#2563eb',
        customClass: {
            confirmButton: 'btn btn-pill btn-primary px-4'
        }
    });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}",
        confirmButtonColor: '#ef4444',
        customClass: {
            confirmButton: 'btn btn-pill btn-danger px-4'
        }
    });
</script>
@endif
</body>
