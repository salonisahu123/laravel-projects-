@extends('layouts.master')

@section('title', 'Employee Transfer - Advanced Setup')

@section('content')

<style>
.emp-transfer-page {
    padding: 10px 0 50px;
    color: #1e293b;
}

/* Breadcrumb */
.transfer-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.transfer-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.transfer-breadcrumb a:hover {
    color: #162d50;
}
.transfer-breadcrumb .current {
    color: #1e293b;
    font-weight: 600;
}

/* Header */
.transfer-header {
    margin-bottom: 22px;
}
.transfer-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.transfer-header p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

/* Guidelines section */
.transfer-rules-container {
    max-width: 960px;
    font-size: 13px;
    line-height: 1.5;
    color: #334155;
    margin-bottom: 20px;
}
.transfer-rules-container .rule-lead-title {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
    letter-spacing: 0.3px;
}
.transfer-rules-container .rule-intro {
    font-size: 13px;
    color: #334155;
    margin-bottom: 8px;
}
.transfer-rules-container .rule-section-title {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    margin-top: 14px;
    margin-bottom: 6px;
}
.transfer-rules-container ul {
    list-style-type: disc;
    padding-left: 20px;
    margin-bottom: 12px;
}
.transfer-rules-container ul li {
    margin-bottom: 4px;
    color: #334155;
    font-size: 13px;
}
.transfer-rules-container strong {
    color: #0f172a;
}

/* Agreement checkbox */
.transfer-agreement-row {
    margin-top: 18px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.transfer-agreement-row input[type="checkbox"] {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #162d50;
}
.transfer-agreement-row label {
    font-size: 13px;
    font-weight: 500;
    color: #1e293b;
    cursor: pointer;
    margin: 0;
    user-select: none;
}

/* Action Cards */
.transfer-cards-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    max-width: 820px;
}
.transfer-action-card {
    flex: 1;
    min-width: 320px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 24px 28px 22px;
    text-align: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}
.transfer-card-heading {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #162d50;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 8px;
}
.transfer-card-heading i {
    font-size: 16px;
    color: #162d50;
}
.transfer-card-desc {
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 16px;
    max-width: 290px;
}

/* Start Button */
.btn-start-action {
    background-color: #cbd5e1;
    border: none;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 20px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: not-allowed;
    opacity: 0.85;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-start-action:disabled {
    cursor: not-allowed;
    pointer-events: none;
}
.btn-start-action.active-enabled {
    background-color: #162d50;
    color: #ffffff;
    cursor: pointer;
    opacity: 1;
    box-shadow: 0 2px 4px rgba(22, 45, 80, 0.25);
    pointer-events: auto;
}
.btn-start-action.active-enabled:hover {
    background-color: #0e1e36;
    color: #ffffff;
}

/* Modal styling matching Runtime HRMS theme */
.transfer-modal .modal-content {
    border: none;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
}
.transfer-modal .modal-header {
    background-color: #f8fafc;
    padding: 14px 20px;
    border-bottom: 1px solid #e2e8f0;
}
.transfer-modal .modal-title {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}
.transfer-modal .modal-body {
    padding: 22px 24px;
}
.transfer-modal .modal-footer {
    border-top: 1px solid #f1f5f9;
    padding: 12px 24px;
}
.transfer-modal .btn-submit-transfer {
    background-color: #162d50;
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 20px;
    border-radius: 4px;
}
.transfer-modal .btn-submit-transfer:hover {
    background-color: #0e1e36;
}
</style>

<div class="emp-transfer-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="transfer-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#advanced">Advanced</a>
        <span>/</span>
        <span class="current">Employee Transfer</span>
    </div>

    <!-- Header -->
    <div class="transfer-header">
        <h3>Employee Transfer</h3>
        <p>Transfer employees between your accounts</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="max-width: 820px;">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="max-width: 820px;">
            <i class="ri-error-warning-line fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Rules Container -->
    <div class="transfer-rules-container">
        
        <div class="rule-lead-title">MUST READ</div>
        <div class="rule-intro">
            This feature can be used to transfer employee records from one account to another
        </div>
        <ul>
            <li>You should have access to Advanced Setup options on the accounts.</li>
            <li>Employees records and data will be COPIED from source account to this account.</li>
            <li>Records will NOT be deleted from source account. You should deactivate the source records after transfer.</li>
            <li>You must have employee records limit available in <strong>destination</strong> account to add employees.</li>
        </ul>

        <div class="rule-section-title">Data that can be transferred:</div>
        <ul>
            <li>Employee Basic info</li>
            <li>Employee Addresses</li>
            <li>Identity information</li>
            <li>Work profile &amp; policies (except time rules)</li>
            <li>Salary revisions</li>
            <li>Documents, Assets, Family members, and Permissions.</li>
            <li>Monthly salary calculations</li>
        </ul>

        <div class="rule-section-title">Following data CANNOT be transferred:</div>
        <ul>
            <li>Any type of requests submitted (leave, claim, missed punch etc.)</li>
            <li>Time Rules applied on Employee Policies page</li>
            <li>Live travel map data</li>
            <li>Workman login sessions</li>
            <li>Projects, tasks and timesheets</li>
            <li>Performance goals, achievements and appraisals.</li>
            <li>Rewards data including badges and gifts given to employee.</li>
        </ul>

        <div class="rule-section-title">Other considerations:</div>
        <ul>
            <li>The employees will have to login on the Workman app using new credentials.</li>
            <li>You should inform employees about the transfer and provide them with their new login details.</li>
        </ul>

    </div>

    <!-- Checkbox Agreement -->
    <div class="transfer-agreement-row">
        <input type="checkbox" id="understandTransferRules">
        <label for="understandTransferRules">
            I understand the transfer rules stated above.
        </label>
    </div>

    <!-- Transfer Action Cards -->
    <div class="transfer-cards-row">
        
        <!-- Transfer Out Card -->
        <div class="transfer-action-card">
            <div>
                <div class="transfer-card-heading">
                    <i class="ri-logout-box-r-line"></i> Transfer Out
                </div>
                <div class="transfer-card-desc">
                    Use this option to transfer records from this account to another account.
                </div>
            </div>
            <div>
                <button type="button" class="btn-start-action" id="btnTransferOut" data-bs-toggle="modal" data-bs-target="#transferOutModal" disabled>
                    Start <i class="ri-arrow-right-line"></i>
                </button>
            </div>
        </div>

        <!-- Transfer In Card -->
        <div class="transfer-action-card">
            <div>
                <div class="transfer-card-heading">
                    <i class="ri-login-box-line"></i> Transfer In
                </div>
                <div class="transfer-card-desc">
                    Use this option to transfer records from another account to this account.
                </div>
            </div>
            <div>
                <button type="button" class="btn-start-action" id="btnTransferIn" data-bs-toggle="modal" data-bs-target="#transferInModal" disabled>
                    Start <i class="ri-arrow-right-line"></i>
                </button>
            </div>
        </div>

    </div>

</div>

<!-- Transfer Out Modal -->
<div class="modal fade transfer-modal" id="transferOutModal" tabindex="-1" aria-labelledby="transferOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferOutModalLabel">
                    <i class="ri-logout-box-r-line me-1" style="color: #162d50;"></i> Transfer Out - Transfer to Another Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('setup.advanced.emp-transfer.process') }}">
                @csrf
                <input type="hidden" name="transfer_type" value="out">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Source Account</label>
                        <input type="text" class="form-control bg-light" value="{{ $business->business_name ?? 'Current Business Account' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Select Employee to Transfer <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Choose Employee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code ?? 'ID: ' . $emp->id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Destination Business Account <span class="text-danger">*</span></label>
                        <select name="target_business_id" class="form-select" required>
                            <option value="">-- Select Destination Business --</option>
                            @foreach($businesses as $b)
                                @if($b->id !== $business->id)
                                    <option value="{{ $b->id }}">{{ $b->business_name ?? $b->name }} (ID: {{ $b->id }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Effective Transfer Date <span class="text-danger">*</span></label>
                        <input type="date" name="effective_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="deactivateSource" name="deactivate_source" value="1" checked>
                        <label class="form-check-label fs-12 text-muted" for="deactivateSource">
                            Deactivate source record after successful transfer
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit-transfer">Initiate Transfer Out</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Transfer In Modal -->
<div class="modal fade transfer-modal" id="transferInModal" tabindex="-1" aria-labelledby="transferInModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferInModalLabel">
                    <i class="ri-login-box-line me-1" style="color: #162d50;"></i> Transfer In - Transfer from Another Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('setup.advanced.emp-transfer.process') }}">
                @csrf
                <input type="hidden" name="transfer_type" value="in">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Destination Account</label>
                        <input type="text" class="form-control bg-light" value="{{ $business->business_name ?? 'Current Business Account' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Source Business Account <span class="text-danger">*</span></label>
                        <select name="source_business_id" class="form-select" required>
                            <option value="">-- Select Source Business --</option>
                            @foreach($businesses as $b)
                                @if($b->id !== $business->id)
                                    <option value="{{ $b->id }}">{{ $b->business_name ?? $b->name }} (ID: {{ $b->id }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Employee Code or Name in Source Account <span class="text-danger">*</span></label>
                        <input type="text" name="source_emp_identifier" class="form-control" placeholder="e.g. SOM001 or John Doe" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Effective Transfer Date <span class="text-danger">*</span></label>
                        <input type="date" name="effective_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="confirmTransferIn" name="confirm_in" value="1" required checked>
                        <label class="form-check-label fs-12 text-muted" for="confirmTransferIn">
                            I confirm to copy this employee record into {{ $business->business_name ?? 'this account' }}
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit-transfer">Initiate Transfer In</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rulesCheckbox = document.getElementById('understandTransferRules');
    const btnTransferOut = document.getElementById('btnTransferOut');
    const btnTransferIn = document.getElementById('btnTransferIn');

    if (rulesCheckbox && btnTransferOut && btnTransferIn) {
        rulesCheckbox.addEventListener('change', function () {
            const isChecked = this.checked;
            
            btnTransferOut.disabled = !isChecked;
            btnTransferIn.disabled = !isChecked;

            if (isChecked) {
                btnTransferOut.classList.add('active-enabled');
                btnTransferIn.classList.add('active-enabled');
            } else {
                btnTransferOut.classList.remove('active-enabled');
                btnTransferIn.classList.remove('active-enabled');
            }
        });
    }
});
</script>

@endsection
