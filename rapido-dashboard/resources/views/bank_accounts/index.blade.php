@extends('layouts.app')

@section('title', 'Driver Bank Accounts KYC')
@section('page-title', 'Captain Bank Accounts KYC Verification')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-primary-subtle text-primary border border-primary-subtle">
                <x-icon name="bank" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">Bank Account KYC Approvals Desk</h4>
                <p class="text-muted small mb-0">Review driver submitted bank accounts, approve verified details, or reject fraudulent/mismatched records before cashouts are enabled.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('drivers.kyc-approvals') }}" class="btn btn-outline-dark shadow-sm fw-semibold">
                <x-icon name="kyc" size="16" class="text-warning" /> Driver KYC Desk
            </a>
            <a href="{{ route('drivers.index') }}" class="btn btn-outline-primary shadow-sm fw-semibold">
                <x-icon name="drivers" size="16" /> Drivers Fleet
            </a>
        </div>
    </div>

    <!-- Summary Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.bank-accounts.index') }}" class="card-custom p-3 d-block text-decoration-none {{ $statusFilter === 'all' ? 'border-primary shadow-sm' : '' }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total Accounts</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($totalCount) }}</div>
                    </div>
                    <div class="avatar-circle" style="background: #eff6ff; color: #2563eb; border-radius: 12px;">
                        <x-icon name="bank" size="19" />
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.bank-accounts.index', ['status' => 'pending']) }}" class="card-custom p-3 d-block text-decoration-none {{ $statusFilter === 'pending' ? 'border-warning shadow-sm' : '' }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Pending Review</div>
                        <div class="fs-4 fw-bold text-warning mt-1">{{ number_format($pendingCount) }}</div>
                    </div>
                    <div class="avatar-circle" style="background: #fef3c7; color: #d97706; border-radius: 12px;">
                        <x-icon name="clock" size="19" />
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.bank-accounts.index', ['status' => 'verified']) }}" class="card-custom p-3 d-block text-decoration-none {{ $statusFilter === 'verified' ? 'border-success shadow-sm' : '' }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Verified / Approved</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($verifiedCount) }}</div>
                    </div>
                    <div class="avatar-circle" style="background: #dcfce7; color: #16a34a; border-radius: 12px;">
                        <x-icon name="check-circle" size="19" />
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.bank-accounts.index', ['status' => 'rejected']) }}" class="card-custom p-3 d-block text-decoration-none {{ $statusFilter === 'rejected' ? 'border-danger shadow-sm' : '' }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Rejected Accounts</div>
                        <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($rejectedCount) }}</div>
                    </div>
                    <div class="avatar-circle" style="background: #fee2e2; color: #dc2626; border-radius: 12px;">
                        <x-icon name="x-circle" size="19" />
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('admin.bank-accounts.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-12">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Filter Status: All Accounts ({{ $totalCount }})</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending Review ({{ $pendingCount }})</option>
                    <option value="verified" {{ $statusFilter === 'verified' ? 'selected' : '' }}>Verified / Approved ({{ $verifiedCount }})</option>
                    <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected ({{ $rejectedCount }})</option>
                </select>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by captain name, phone, bank name, or account number..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Apply Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-light border" title="Reset Search"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bank Accounts Table Card -->
    <div class="card-custom overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
            <span class="fw-bold text-dark small text-uppercase">
                <i class="fa-solid fa-list-check text-primary me-1"></i> Driver Bank Accounts List ({{ $bankAccounts->total() }})
            </span>
            <div class="d-flex align-items-center gap-2">
                @if($pendingCount > 0)
                    <span class="badge bg-warning text-dark px-3 py-1 fw-bold rounded-pill">
                        {{ $pendingCount }} Pending Approvals
                    </span>
                @else
                    <span class="badge bg-success-subtle text-success px-3 py-1 fw-bold rounded-pill">
                        All Caught Up
                    </span>
                @endif
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4"># ID</th>
                        <th>Captain / Driver</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>IFSC / Swift</th>
                        <th>Type</th>
                        <th>Verification Status</th>
                        <th>Audit Details</th>
                        <th>Submitted At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($bankAccounts as $account)
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">#{{ $account->id }}</td>
                            <td>
                                @if($account->driver)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.8rem; background: #e0f2fe; color: #0284c7;">
                                            {{ strtoupper(substr($account->driver->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('drivers.show', $account->driver) }}" class="fw-bold text-dark text-decoration-none">
                                                {{ $account->driver->name }}
                                            </a>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-phone me-1"></i>{{ $account->driver->phone }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted italic">Unlinked Driver (#{{ $account->driver_id }})</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $account->bank_name }}</span>
                            </td>
                            <td>
                                <span class="font-monospace fw-bold text-dark bg-light px-2 py-1 rounded border">
                                    {{ $account->masked_account_number }}
                                </span>
                            </td>
                            <td>
                                <span class="font-monospace text-muted">{{ $account->ifsc_code ?: 'N/A' }}</span>
                            </td>
                            <td>
                                @if($account->is_primary)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                        <i class="fa-solid fa-star me-1"></i>Primary
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border px-2 py-1">Secondary</span>
                                @endif
                            </td>
                            <td>
                                @if($account->isVerified())
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="fa-solid fa-circle-check me-1"></i>Verified
                                    </span>
                                @elseif($account->isRejected())
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="{{ $account->rejection_reason }}">
                                        <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                        <i class="fa-solid fa-clock-rotate-left me-1"></i>Pending Review
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($account->actionedByUser)
                                    <div class="text-dark fw-semibold" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-user-shield text-primary me-1"></i>{{ $account->actionedByUser->name }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        {{ $account->actioned_at?->format('d M Y, h:i A') }}
                                    </div>
                                @elseif($account->rejection_reason)
                                    <div class="text-danger small" style="max-width: 160px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $account->rejection_reason }}">
                                        Reason: {{ $account->rejection_reason }}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted" style="font-size: 0.78rem;">
                                    {{ $account->created_at->format('d M Y') }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    <a href="{{ route('admin.bank-accounts.show', $account) }}" class="btn btn-sm btn-light border" title="View KYC Details">
                                        <i class="fa-solid fa-eye text-secondary"></i>
                                    </a>

                                    @if(! $account->isVerified())
                                        <!-- Approve Action -->
                                        <form method="POST" action="{{ route('admin.bank-accounts.approve', $account) }}" onsubmit="return confirm('Are you sure you want to approve this bank account for Captain {{ addslashes($account->driver?->name ?? 'Driver') }}? Cashout requests will be enabled.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success text-white shadow-sm" title="Approve Bank Account">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if(! $account->isRejected())
                                        <!-- Reject Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal-{{ $account->id }}" title="Reject Bank Account">
                                            <i class="fa-solid fa-ban"></i> Reject
                                        </button>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal-{{ $account->id }}" tabindex="-1" aria-labelledby="rejectModalLabel-{{ $account->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content shadow">
                                                    <form method="POST" action="{{ route('admin.bank-accounts.reject', $account) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-header bg-danger text-white">
                                                            <h6 class="modal-title fw-bold" id="rejectModalLabel-{{ $account->id }}">
                                                                <i class="fa-solid fa-triangle-exclamation me-1"></i> Reject Bank Account #{{ $account->id }}
                                                            </h6>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="alert alert-warning small mb-3">
                                                                <i class="fa-solid fa-info-circle me-1"></i> Rejecting this bank account will immediately disable cashouts to this account and inform Captain <strong>{{ $account->driver?->name }}</strong>.
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-dark">Bank & Account Details</label>
                                                                <div class="p-2 bg-light rounded border small">
                                                                    <div><strong>Bank:</strong> {{ $account->bank_name }}</div>
                                                                    <div><strong>Account:</strong> {{ $account->masked_account_number }}</div>
                                                                    <div><strong>IFSC / Swift:</strong> {{ $account->ifsc_code ?: 'N/A' }}</div>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="reason-{{ $account->id }}" class="form-label small fw-bold text-dark">
                                                                    Rejection Reason <span class="text-danger">*</span>
                                                                </label>
                                                                <textarea class="form-control" id="reason-{{ $account->id }}" name="rejection_reason" rows="3" required minlength="3" maxlength="500" placeholder="e.g. Bank statement name mismatch with captain identity document, or invalid account number."></textarea>
                                                                <div class="form-text text-muted small">Please provide a clear reason that will be visible to the captain.</div>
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
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <div class="mb-2"><i class="fa-solid fa-building-columns fa-3x text-muted opacity-50"></i></div>
                                <h6 class="fw-bold">No Bank Accounts Found</h6>
                                <p class="small mb-0">No driver bank accounts match the selected status or search query.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bankAccounts->hasPages())
            <div class="p-3 border-top bg-light">
                {{ $bankAccounts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

