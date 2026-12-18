@extends('layouts.app')

@section('title', 'Bank Account KYC Details')
@section('page-title', 'Bank Account KYC Review #' . $bankAccount->id)

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-building-columns text-primary me-2"></i>Bank Account KYC Detail #{{ $bankAccount->id }}
            </h4>
            <p class="text-muted small mb-0">Detailed financial KYC verification profile for Captain {{ $bankAccount->driver?->name }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-outline-dark d-inline-flex align-items-center gap-2 shadow-sm fw-semibold">
                <i class="fa-solid fa-arrow-left"></i> Back to Bank Accounts KYC
            </a>
            @if($bankAccount->driver)
                <a href="{{ route('drivers.show', $bankAccount->driver) }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-user-tie"></i> Captain Profile
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Details Card -->
        <div class="col-lg-8 col-md-12">
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-landmark text-primary me-2"></i>Banking Details
                    </h5>
                    <div>
                        @if($bankAccount->isVerified())
                            <span class="badge bg-success-subtle text-success px-3 py-2 fs-6 border border-success-subtle">
                                <i class="fa-solid fa-circle-check me-1"></i>Verified & Approved
                            </span>
                        @elseif($bankAccount->isRejected())
                            <span class="badge bg-danger-subtle text-danger px-3 py-2 fs-6 border border-danger-subtle">
                                <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning px-3 py-2 fs-6 border border-warning-subtle">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i>Pending Verification
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">Bank Name</label>
                        <div class="fs-6 fw-bold text-dark mt-1">{{ $bankAccount->bank_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">Masked Account Number</label>
                        <div class="fs-6 font-monospace fw-bold text-dark mt-1">{{ $bankAccount->masked_account_number }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">IFSC / Swift Code</label>
                        <div class="fs-6 font-monospace text-dark mt-1">{{ $bankAccount->ifsc_code ?: 'Not provided' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">Account Priority</label>
                        <div class="mt-1">
                            @if($bankAccount->is_primary)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                    <i class="fa-solid fa-star me-1"></i>Primary Payout Account
                                </span>
                            @else
                                <span class="badge bg-light text-secondary border px-2 py-1">Secondary Account</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">Linked Captain</label>
                        <div class="fs-6 fw-bold text-dark mt-1">
                            @if($bankAccount->driver)
                                <a href="{{ route('drivers.show', $bankAccount->driver) }}" class="text-decoration-none">
                                    {{ $bankAccount->driver->name }} ({{ $bankAccount->driver->phone }})
                                </a>
                            @else
                                <span class="text-muted">Driver #{{ $bankAccount->driver_id }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-semibold">Date Submitted</label>
                        <div class="fs-6 text-dark mt-1">{{ $bankAccount->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                @if($bankAccount->rejection_reason)
                    <div class="alert alert-danger mt-4 mb-0">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-ban me-1"></i>Rejection Notice</div>
                        <div class="small">{{ $bankAccount->rejection_reason }}</div>
                    </div>
                @endif
            </div>

            <!-- KYC Action Card -->
            <div class="card-custom p-4">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="fa-solid fa-user-check text-success me-2"></i>KYC Verification Actions
                </h5>

                <div class="d-flex flex-wrap gap-2">
                    @if(! $bankAccount->isVerified())
                        <form method="POST" action="{{ route('admin.bank-accounts.approve', $bankAccount) }}" onsubmit="return confirm('Are you sure you want to approve this bank account?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success d-inline-flex align-items-center gap-2 fw-bold text-white shadow-sm px-4">
                                <i class="fa-solid fa-circle-check"></i> Approve Bank Account
                            </button>
                        </form>
                    @endif

                    @if(! $bankAccount->isRejected())
                        <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center gap-2 fw-semibold px-4" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fa-solid fa-circle-xmark"></i> Reject Bank Account
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Audit Log -->
        <div class="col-lg-4 col-md-12">
            <div class="card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fa-solid fa-clock-rotate-left text-muted me-2"></i>Audit Information
                </h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-3 pb-3 border-bottom">
                        <span class="text-muted d-block">KYC Decision Status</span>
                        <strong class="text-capitalize text-dark">{{ $bankAccount->status }}</strong>
                    </li>
                    <li class="mb-3 pb-3 border-bottom">
                        <span class="text-muted d-block">Actioned By Admin</span>
                        <strong class="text-dark">{{ $bankAccount->actionedByUser?->name ?: 'Not actioned yet' }}</strong>
                    </li>
                    <li class="mb-3 pb-3 border-bottom">
                        <span class="text-muted d-block">Actioned At</span>
                        <strong class="text-dark">{{ $bankAccount->actioned_at?->format('d M Y, h:i A') ?: 'N/A' }}</strong>
                    </li>
                    <li>
                        <span class="text-muted d-block">Eligible for Cashout Transfer</span>
                        @if($bankAccount->isVerified())
                            <strong class="text-success"><i class="fa-solid fa-check me-1"></i>Eligible</strong>
                        @else
                            <strong class="text-danger"><i class="fa-solid fa-xmark me-1"></i>Ineligible (Blocked)</strong>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if(! $bankAccount->isRejected())
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <form method="POST" action="{{ route('admin.bank-accounts.reject', $bankAccount) }}">
                @csrf
                @method('PATCH')
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold" id="rejectModalLabel">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Reject Bank Account #{{ $bankAccount->id }}
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modal_rejection_reason" class="form-label small fw-bold text-dark">
                            Rejection Reason <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="modal_rejection_reason" name="rejection_reason" rows="3" required minlength="3" maxlength="500" placeholder="Please specify why this bank account is being rejected..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold">
                        <i class="fa-solid fa-ban me-1"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

