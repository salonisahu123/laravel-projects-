@extends('layouts.master')

@section('title', 'Employee Code - Advanced Setup')

@section('content')

<style>
.empcode-page {
    padding: 10px 0 40px;
}

.empcode-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.empcode-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.empcode-breadcrumb a:hover {
    color: #162d50;
}

.empcode-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e2e8f0;
}

.empcode-title-box h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.empcode-title-box p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.setup-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 24px;
    height: 100%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

/* Custom switch */
.custom-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 22px;
    margin: 0;
    flex-shrink: 0;
}
.custom-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.custom-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.25s;
    border-radius: 22px;
}
.custom-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.25s;
    border-radius: 50%;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
.custom-switch input:checked + .custom-slider {
    background-color: #162d50;
}
.custom-switch input:checked + .custom-slider:before {
    transform: translateX(22px);
}

.toggle-label {
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
    margin: 0;
    user-select: none;
}

/* Form row aligned matching screenshot */
.form-field-row {
    display: flex;
    align-items: center;
    margin-bottom: 14px;
}
.form-field-label {
    width: 130px;
    font-size: 13px;
    color: #475569;
    font-weight: 500;
    margin: 0;
}
.form-field-input {
    flex-grow: 1;
}
.form-field-input .form-control {
    border-radius: 4px;
    border-color: #cbd5e1;
    font-size: 13px;
    color: #1e293b;
    padding: 6px 12px;
}
.form-field-input .form-control:focus {
    border-color: #162d50;
    box-shadow: 0 0 0 2px rgba(22, 45, 80, 0.15);
}

/* Preview Card */
.preview-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    text-align: center;
    margin-bottom: 18px;
}
.preview-codes-list {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    color: #475569;
    font-family: inherit;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Save Button */
.btn-save-theme {
    background-color: #162d50;
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 24px;
    border-radius: 4px;
    transition: all 0.15s;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-save-theme:hover {
    background-color: #0e1e36;
    color: #ffffff;
}

/* Regenerate Codes link */
.btn-regenerate-link {
    color: #be3a34;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: color 0.15s;
}
.btn-regenerate-link:hover {
    color: #a82e28;
    text-decoration: underline;
}

.maint-success-note {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #00b894;
    font-size: 13px;
    font-weight: 500;
    margin-left: 14px;
}
.maint-success-note i {
    font-size: 15px;
    color: #00b894;
}

/* Confirm Action Modal */
.confirm-action-modal .modal-content {
    border: none;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
}
.confirm-action-modal .modal-header {
    background-color: #fed7aa;
    padding: 12px 20px;
    border-bottom: 1px solid #fdba74;
}
.confirm-action-modal .modal-title {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}
.confirm-action-modal .btn-close {
    font-size: 11px;
    padding: 6px;
}
.confirm-action-modal .modal-body {
    padding: 22px 24px 16px;
    color: #1e293b;
}
.confirm-action-modal .warning-badge-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.confirm-action-modal .badge-dark-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background-color: #1e293b;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
    line-height: 1;
}
.confirm-action-modal .warning-text-title {
    color: #e11d48;
    font-weight: 700;
    font-size: 14px;
}
.confirm-action-modal .warning-lead-msg {
    font-weight: 700;
    color: #1e293b;
    font-size: 13.5px;
    line-height: 1.45;
    margin-bottom: 8px;
}
.confirm-action-modal .warning-sub-msg {
    font-size: 12px;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 18px;
}
.confirm-action-modal .sort-label {
    font-weight: 600;
    color: #334155;
    font-size: 13px;
    margin-bottom: 8px;
}
.confirm-action-modal .form-check {
    margin-bottom: 6px;
    padding-left: 1.6em;
}
.confirm-action-modal .form-check-input {
    cursor: pointer;
    width: 14px;
    height: 14px;
    margin-top: 0.25em;
}
.confirm-action-modal .form-check-input:checked {
    background-color: #0284c7;
    border-color: #0284c7;
}
.confirm-action-modal .form-check-label {
    font-size: 13px;
    color: #334155;
    cursor: pointer;
}
.confirm-action-modal .confirm-type-label {
    font-size: 13px;
    color: #334155;
    font-weight: 500;
    margin-top: 16px;
    margin-bottom: 6px;
}
.confirm-action-modal .confirm-input {
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 7px 12px;
    font-size: 13px;
    color: #1e293b;
    width: 100%;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.confirm-action-modal .confirm-input:focus {
    outline: none;
    border-color: #fb923c;
    box-shadow: 0 0 0 2px rgba(251, 146, 60, 0.2);
}
.confirm-action-modal .continue-prompt {
    font-size: 12.5px;
    color: #475569;
    margin-top: 12px;
    margin-bottom: 4px;
}
.confirm-action-modal .modal-footer {
    border-top: none;
    padding: 10px 24px 22px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 14px;
}
.confirm-action-modal .btn-cancel-modal {
    background: none;
    border: none;
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    padding: 6px 12px;
    cursor: pointer;
    text-decoration: none;
}
.confirm-action-modal .btn-cancel-modal:hover {
    color: #1e293b;
}
.confirm-action-modal .btn-regenerate-submit {
    background-color: #fed7aa;
    border: 1px solid #fdba74;
    color: #7c2d12;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 22px;
    border-radius: 4px;
    transition: all 0.2s ease;
    cursor: not-allowed;
    opacity: 0.75;
}
.confirm-action-modal .btn-regenerate-submit:not(:disabled) {
    background-color: #fb923c;
    border-color: #f97316;
    color: #ffffff;
    cursor: pointer;
    opacity: 1;
    box-shadow: 0 2px 4px rgba(251, 146, 60, 0.25);
}
.confirm-action-modal .btn-regenerate-submit:not(:disabled):hover {
    background-color: #ea580c;
    border-color: #ea580c;
}
</style>

<div class="empcode-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="empcode-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#advanced">Advanced</a>
        <span>/</span>
        <span class="text-dark fw-semibold">Employee Code</span>
    </div>

    <!-- Header -->
    <div class="empcode-header">
        <div class="empcode-title-box">
            <h3>Employee Code</h3>
            <p>Enable or disable automatic employee code generation and employee code format</p>
        </div>
        <div>
            <a href="{{ route('setup') }}#advanced" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ri-error-warning-line fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="empCodeForm" method="POST" action="{{ route('setup.advanced.emp-code.update') }}">
        @csrf

        <div class="row g-4 mb-4">
            <!-- Left Card: Form Settings -->
            <div class="col-lg-6">
                <div class="setup-box">
                    
                    <!-- Toggle Switch Row -->
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <label class="custom-switch">
                            <input type="checkbox" name="auto_generate" value="1" id="autoGenerate" 
                                {{ ($settings->auto_generate ?? true) ? 'checked' : '' }}>
                            <span class="custom-slider"></span>
                        </label>
                        <label class="toggle-label" for="autoGenerate">
                            Enable Automatic Employee Code Generation
                        </label>
                    </div>

                    <!-- Prefix -->
                    <div class="form-field-row">
                        <label class="form-field-label">Prefix</label>
                        <div class="form-field-input">
                            <input type="text" name="prefix" id="inputPrefix" class="form-control" 
                                value="{{ $settings->prefix ?? 'SOM' }}" placeholder="e.g. SOM">
                        </div>
                    </div>

                    <!-- Length -->
                    <div class="form-field-row">
                        <label class="form-field-label">Length</label>
                        <div class="form-field-input">
                            <input type="number" name="length" id="inputLength" class="form-control" 
                                value="{{ $settings->length ?? 3 }}" min="1" max="10">
                        </div>
                    </div>

                    <!-- Suffix -->
                    <div class="form-field-row mb-0">
                        <label class="form-field-label">Suffix</label>
                        <div class="form-field-input">
                            <input type="text" name="suffix" id="inputSuffix" class="form-control" 
                                value="{{ $settings->suffix ?? '' }}" placeholder="Optional suffix">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Card: Live Preview -->
            <div class="col-lg-6">
                <div class="setup-box d-flex flex-column justify-content-center">
                    <div class="preview-title">
                        Preview Employee Codes
                    </div>
                    <div class="preview-codes-list" id="previewContainer">
                        <span id="preview-1">SOM001</span>
                        <span id="preview-2">SOM002</span>
                        <span id="preview-3">SOM010</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Action Bar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <div class="d-flex align-items-center">
                <button type="submit" class="btn-save-theme" id="btnSave">
                    <i class="ri-save-line"></i> Save
                </button>
                <div class="maint-success-note d-none" id="saveSuccessNote">
                    <i class="ri-checkbox-circle-line"></i>
                    <span>Changes successfully saved</span>
                </div>
            </div>

            <div>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#confirmRegenerateModal" class="btn-regenerate-link">
                    <i class="ri-refresh-line"></i> Regenerate Codes
                </a>
            </div>
        </div>

    </form>

    <!-- Modal: Confirm Action (Matching Screenshot) -->
    <div class="modal fade confirm-action-modal" id="confirmRegenerateModal" tabindex="-1" aria-labelledby="confirmRegenerateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 490px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmRegenerateModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="regenerateCodesForm" method="POST" action="{{ route('setup.advanced.emp-code.regenerate') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="warning-badge-row">
                            <span class="badge-dark-icon">?</span>
                            <span class="warning-text-title">Warning!</span>
                        </div>

                        <div class="warning-lead-msg">
                            This will re-generate employee codes for all active employees and existing codes will be overwritten!
                        </div>

                        <div class="warning-sub-msg">
                            If you have an existing excel import template with data, DO NOT import it again.
                        </div>

                        <div class="sort-label">Sort employees by:</div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort_by" id="sortByJoiningDate" value="joining_date" checked>
                            <label class="form-check-label" for="sortByJoiningDate">
                                Date of Joining
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="sort_by" id="sortByName" value="name">
                            <label class="form-check-label" for="sortByName">
                                Employee's Name
                            </label>
                        </div>

                        <div class="confirm-type-label">
                            Type 'regenerate' to confirm:
                        </div>
                        <input type="text" name="confirm_text" id="confirmTextInput" class="confirm-input" placeholder="regenerate" autocomplete="off">

                        <div class="continue-prompt">
                            Are you sure you want to continue?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel-modal" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-regenerate-submit" id="btnSubmitRegenerate" disabled>Regenerate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function updatePreview() {
    const prefix = document.getElementById('inputPrefix').value || '';
    const length = Math.max(1, parseInt(document.getElementById('inputLength').value) || 3);
    const suffix = document.getElementById('inputSuffix').value || '';

    function formatCode(num) {
        return prefix + String(num).padStart(length, '0') + suffix;
    }

    document.getElementById('preview-1').textContent = formatCode(1);
    document.getElementById('preview-2').textContent = formatCode(2);
    document.getElementById('preview-3').textContent = formatCode(10);
}

document.getElementById('inputPrefix').addEventListener('input', updatePreview);
document.getElementById('inputLength').addEventListener('input', updatePreview);
document.getElementById('inputSuffix').addEventListener('input', updatePreview);

// Run initial preview
updatePreview();

// AJAX Save handler
document.getElementById('empCodeForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = document.getElementById('btnSave');
    const note = document.getElementById('saveSuccessNote');
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="ri-loader-4-line spin"></i> Saving...';
    note.classList.add('d-none');

    const formData = new FormData(this);

    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        if (data.success) {
            note.classList.remove('d-none');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        // fallback
        document.getElementById('empCodeForm').submit();
    });
});

// Confirm Regenerate Modal Dynamic Logic
const confirmInput = document.getElementById('confirmTextInput');
const btnRegenerateSubmit = document.getElementById('btnSubmitRegenerate');
const confirmModalEl = document.getElementById('confirmRegenerateModal');

if (confirmInput && btnRegenerateSubmit) {
    confirmInput.addEventListener('input', function() {
        if (this.value.trim().toLowerCase() === 'regenerate') {
            btnRegenerateSubmit.disabled = false;
        } else {
            btnRegenerateSubmit.disabled = true;
        }
    });

    if (confirmModalEl) {
        confirmModalEl.addEventListener('hidden.bs.modal', function () {
            confirmInput.value = '';
            btnRegenerateSubmit.disabled = true;
        });
    }

    const regForm = document.getElementById('regenerateCodesForm');
    if (regForm) {
        regForm.addEventListener('submit', function() {
            btnRegenerateSubmit.disabled = true;
            btnRegenerateSubmit.innerHTML = '<i class="ri-loader-4-line spin"></i> Regenerating...';
        });
    }
}
</script>

@endsection
