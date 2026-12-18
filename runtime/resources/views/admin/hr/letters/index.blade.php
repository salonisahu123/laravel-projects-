@extends('layouts.master')
@section('title') Letters @endsection

@section('content')

<!-- Toast / Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #10b981 !important;">
        <i class="ri-checkbox-circle-line fs-18 me-2 text-success"></i>
        <div class="flex-grow-1 fs-13">{{ session('success') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #ef4444 !important;">
        <i class="ri-error-warning-line fs-18 me-2 text-danger"></i>
        <div class="flex-grow-1 fs-13">{{ session('error') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
    .letters-page {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .btn-top-history {
        background-color: #c93b2b;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-top-history:hover {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .btn-top-add {
        background-color: #c93b2b;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-top-add:hover {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .btn-top-help {
        background-color: #00b074;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-top-help:hover {
        background-color: #009663;
        color: #ffffff;
    }
    .table-letters thead th {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 16px;
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-letters tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .btn-actions-dropdown {
        background-color: #c93b2b;
        color: #ffffff;
        border: none;
        font-size: 12px;
        font-weight: 500;
        padding: 4px 12px;
        border-radius: 4px;
        transition: background-color 0.2s;
    }
    .btn-actions-dropdown:hover, .btn-actions-dropdown:focus {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .field-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11.5px;
        color: #1e293b;
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 2px 7px;
        border-radius: 4px;
    }
    .dynamic-group-header {
        background-color: #5c7080;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 7px 12px;
        border-radius: 4px;
        margin-top: 10px;
        margin-bottom: 4px;
    }
    .dynamic-group-header:first-child {
        margin-top: 0;
    }
    .form-control-custom {
        font-size: 13px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 7px 12px;
        color: #1e293b;
    }
    .form-control-custom:focus {
        border-color: #00b074;
        box-shadow: 0 0 0 2px rgba(0, 176, 116, 0.15);
        outline: none;
    }
    .accordion-button:not(.collapsed) {
        color: #0f172a;
        background-color: #f8fafc;
        box-shadow: none;
    }
    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(0,0,0,.125);
    }
    .accordion-button {
        font-size: 13px;
        font-weight: 500;
        padding: 12px 16px;
    }
    .accordion-body {
        font-size: 12.5px;
        color: #475569;
        line-height: 1.5;
        padding: 12px 16px;
        background-color: #fafbfc;
    }
</style>

<div class="letters-page">

    <!-- Top Header matching Runtime HRMS Screenshot -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <ol class="breadcrumb m-0 mb-1 fs-12">
                <li class="breadcrumb-item text-muted">HR Management</li>
                <li class="breadcrumb-item active text-muted">Letters</li>
            </ol>
            <h4 class="fw-bold mb-1" style="color: #0f172a; font-size: 20px;">Letters</h4>
            <p class="text-muted mb-0 fs-13">Save pre-defined formats to generate letters dynamically</p>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn-top-history shadow-none" data-bs-toggle="modal" data-bs-target="#historyModal">
                <i class="ri-history-line fs-15"></i> History
            </button>
            <button type="button" class="btn-top-add shadow-none" data-bs-toggle="modal" data-bs-target="#addLetterModal">
                <i class="ri-add-line fs-16"></i> Add New
            </button>
            <button type="button" class="btn-top-help shadow-none" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line fs-15"></i> Read Help
            </button>
        </div>
    </div>

    <!-- Main Two-Column Row matching Screenshot 3 -->
    <div class="row g-3 mb-4">
        
        <!-- Left Column: Letter Templates Table (width ~55%) -->
        <div class="col-lg-7 col-md-12">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-letters align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 55%;">LETTER NAME</th>
                                    <th style="width: 25%;">LAST UPDATED</th>
                                    <th style="width: 20%; text-align: right;">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $tpl)
                                    <tr>
                                        <!-- Letter Name Column -->
                                        <td>
                                            <div class="fw-bold" style="color: #0f172a; font-size: 13px;">
                                                {{ $tpl->title }}
                                            </div>
                                            @if($tpl->description)
                                                <div class="text-muted mt-1" style="font-size: 11.5px; line-height: 1.4;">
                                                    {{ $tpl->description }}
                                                </div>
                                            @else
                                                <div class="text-muted mt-1 fst-italic" style="font-size: 11.5px;">
                                                    No Description
                                                </div>
                                            @endif

                                            @if($tpl->is_offer_letter)
                                                <div class="mt-1">
                                                    <span class="badge bg-purple-subtle text-purple border border-purple-subtle" style="font-size: 10px; color: #6f42c1; background-color: #f3e8ff;">
                                                        <i class="ri-user-star-line me-1"></i> Offer Letter
                                                    </span>
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Last Updated Column -->
                                        <td>
                                            <div class="text-secondary fw-medium fs-12 text-uppercase">
                                                {{ $tpl->updated_at ? \Carbon\Carbon::parse($tpl->updated_at)->format('d-M-Y') : '12-SEP-2025' }}
                                            </div>
                                        </td>

                                        <!-- Actions Column matching screenshot Actions dropdown -->
                                        <td style="text-align: right;">
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-actions-dropdown dropdown-toggle shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 fs-13 py-1" style="min-width: 175px; border-radius: 6px;">
                                                    <li>
                                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="openGenerateModal({{ $tpl->id }}, '{{ addslashes($tpl->title) }}')">
                                                            <i class="ri-file-text-line text-primary fs-15"></i>
                                                            <span>Generate Letter</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('hr.letters.downloadTemplate', $tpl->id) }}">
                                                            <i class="ri-download-2-line text-success fs-15"></i>
                                                            <span>Download Template</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="openEditModal({{ $tpl->id }}, '{{ addslashes($tpl->title) }}', '{{ addslashes($tpl->description ?? '') }}', {{ $tpl->is_offer_letter ? 1 : 0 }})">
                                                            <i class="ri-edit-line text-warning fs-15"></i>
                                                            <span>Edit</span>
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider my-1"></li>
                                                    <li>
                                                        <form action="{{ route('hr.letters.destroy', $tpl->id) }}" method="POST" onsubmit="return confirm('Delete this letter template?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2">
                                                                <i class="ri-delete-bin-line fs-15"></i>
                                                                <span>Delete</span>
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted fst-italic fs-13">
                                            No letter templates found. Click "Add New" to upload one.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: List of Dynamic Field Codes (width ~45%) matching Screenshot 3 -->
        <div class="col-lg-5 col-md-12">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3">
                    <h5 class="fw-bold mb-1" style="font-size: 14px; color: #0f172a;">List of Dynamic Field Codes</h5>
                    <p class="text-muted fs-12 mb-3">Use these field codes in your template to dynamically replace with actual values when generating a letter.</p>

                    <!-- Search Box matching screenshot -->
                    <div class="position-relative mb-2">
                        <i class="ri-search-line position-absolute text-muted" style="top: 8px; left: 10px; font-size: 14px;"></i>
                        <input type="text" id="fieldSearchInput" class="form-control form-control-sm ps-4 py-1" placeholder="Search fields" style="border: 1px solid #d1d5db; border-radius: 4px; font-size: 12px; height: 32px;">
                    </div>

                    <!-- Dynamic Fields Container -->
                    <div style="max-height: 480px; overflow-y: auto;" id="dynamicFieldsContainer">
                        @foreach($dynamicFieldGroups as $groupName => $fields)
                            <div class="field-group-section mb-2" data-group="{{ strtolower($groupName) }}">
                                <div class="dynamic-group-header">{{ $groupName }}</div>
                                
                                @foreach($fields as $f)
                                    <div class="dynamic-field-row d-flex align-items-center justify-content-between px-2 py-2 border-bottom" data-search="{{ strtolower($f['name'] . ' ' . $f['sub'] . ' ' . $f['code']) }}">
                                        <div class="pe-2">
                                            <div class="fw-medium text-dark" style="font-size: 12px;">{{ $f['name'] }}</div>
                                            @if(!empty($f['sub']))
                                                <div class="text-muted" style="font-size: 10.5px; line-height: 1.3;">{{ $f['sub'] }}</div>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                            <span class="field-code-badge">{{ $f['code'] }}</span>
                                            <button type="button" class="btn btn-sm btn-link p-0 text-secondary copy-field-btn shadow-none" data-code="{{ $f['code'] }}" title="Copy Code">
                                                <i class="ri-file-copy-line fs-14"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Frequently Asked Questions Accordion matching Screenshot 3 -->
    <div class="card border-0 shadow-sm rounded-3 mt-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="fs-18">💡</span>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: #0f172a;">Frequently Asked Questions</h5>
            </div>

            <div class="accordion accordion-flush" id="faqAccordion">
                
                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="faqHeading1">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1">
                            Can the letter be sent via email?
                        </button>
                    </h2>
                    <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, when generating any letter, you can check the option to send a copy directly to the employee's registered email address. The generated document will be delivered to their inbox.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="faqHeading2">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                            Can the letter be saved in the employee's document folder?
                        </button>
                    </h2>
                    <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, generated letters can be automatically saved in the employee's document repository in HRMS. Both HR admins and the employee can review it anytime under their profile documents.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="faqHeading3">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                            What are dynamic fields?
                        </button>
                    </h2>
                    <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Dynamic fields are smart placeholder tags enclosed in curly braces, such as <code>{employee_name}</code>, <code>{designation}</code>, and <code>{date_of_issue}</code>. When you generate a letter for a staff member, the system automatically replaces these tags with real employee and company data.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="faqHeading4">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                            Can the same letter template be used multiple times?
                        </button>
                    </h2>
                    <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes! Once you upload a master template, you can use it repeatedly to generate individual letters for as many employees as needed across any branch or division.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="faqHeading5">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                            Can I create our own custom HR letters?
                        </button>
                    </h2>
                    <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, absolutely. You can prepare any letter format in Microsoft Word (.docx), copy the relevant dynamic field codes from the list on the right, paste them into your Word file, and upload it via the "Add New" button.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeading6">
                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse6" aria-expanded="false" aria-controls="faqCollapse6">
                            Can we upload our company's HR letter format and have the system automatically fetch employee details from the HRMS?
                        </button>
                    </h2>
                    <div id="faqCollapse6" class="accordion-collapse collapse" aria-labelledby="faqHeading6" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes! Simply take your existing company letterhead in Word (.docx), replace candidate-specific texts with dynamic codes (e.g. employee name with <code>{employee_name}</code>, CTC with <code>{annual_ctc}</code>), and upload it. The system will merge active employee records automatically.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- ================= MODAL 1: ADD NEW LETTER (Matching Screenshot 1) ================= -->
<div class="modal fade" id="addLetterModal" tabindex="-1" aria-labelledby="addLetterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <!-- Modal Header -->
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="addLetterModalLabel">Add New Letter</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('hr.letters.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-2">
                    
                    <!-- Letter Name -->
                    <div class="mb-2">
                        <label class="form-label fs-12 text-secondary mb-1">Letter Name <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-custom shadow-none w-100" required autocomplete="off">
                    </div>

                    <!-- This is an offer letter toggle switch matching screenshot 1 -->
                    <div class="form-check form-switch mb-3 mt-2 d-flex align-items-center gap-2">
                        <input class="form-check-input shadow-none m-0 cursor-pointer" type="checkbox" name="is_offer_letter" id="addIsOffer" value="1">
                        <label class="form-check-label fs-13 text-dark cursor-pointer mb-0" for="addIsOffer">
                            This is an offer letter <i class="ri-information-line fs-14" style="color: #6f42c1;" title="Offer letters are used for candidate onboarding"></i>
                        </label>
                    </div>

                    <!-- Description -->
                    <div class="mb-2">
                        <label class="form-label fs-12 text-secondary mb-1">Description</label>
                        <textarea name="description" rows="3" class="form-control form-control-custom shadow-none w-100"></textarea>
                    </div>

                    <!-- Callout Alert Box matching Screenshot 1 -->
                    <div class="p-2 mb-3 rounded" style="background-color: #fef2f2; border: 1px solid #fee2e2;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="ri-information-line text-danger fs-15 mt-0 flex-shrink-0"></i>
                            <div class="fs-11 text-danger" style="line-height: 1.4;">
                                The description entered here will be included in the email sent to the employee. You can briefly describe why this letter is issued, or leave empty if not required.
                            </div>
                        </div>
                    </div>

                    <!-- Upload Template matching screenshot 1 -->
                    <div class="mb-1">
                        <label class="form-label fs-12 text-secondary mb-1">Upload Template <span class="text-danger">*</span></label>
                        <input type="file" name="template_file" class="form-control form-control-custom shadow-none" accept=".docx" required>
                    </div>
                    <div class="text-muted fs-11 mt-1">Allowed files: .docx only</div>

                </div>

                <!-- Modal Footer matching Screenshot 1 -->
                <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none d-inline-flex align-items-center gap-1" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 5px; font-size: 13px; font-weight: 500; padding: 6px 20px;">
                        <i class="ri-save-line fs-14"></i> Save
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL 2: LETTER GENERATION HISTORY (Matching Screenshot 2) ================= -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 680px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <!-- Modal Header -->
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="historyModalLabel">Letter Generation History</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-2">
                <div class="table-responsive border rounded">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">REPORT DESCRIPTION</th>
                                <th style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; width: 25%;">REQUESTED</th>
                                <th style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; width: 15%; text-align: center;">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $h)
                                <tr>
                                    <td>
                                        <div class="fw-medium text-dark fs-12">{{ $h->description ?? ($h->template->title . ' - ' . $h->employee->first_name . ' ' . $h->employee->last_name) }}</div>
                                    </td>
                                    <td>
                                        <div class="text-secondary fs-12">
                                            {{ $h->created_at->format('d-M-Y h:i A') }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-semibold">
                                            {{ $h->status ?? 'Completed' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted fs-13">
                                        No history found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="fs-12 text-muted mt-3 d-flex align-items-center gap-1">
                    <i class="ri-information-line fs-14"></i>
                    <span>Note: This history is retained for last 90 days only</span>
                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex justify-content-end">
                <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- ================= MODAL 3: GENERATE LETTER MODAL ================= -->
<div class="modal fade" id="generateLetterModal" tabindex="-1" aria-labelledby="generateLetterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="modal-title fs-15 fw-bold text-dark" id="generateLetterModalLabel">Generate Letter</h5>
                    <div class="text-muted fs-12" id="genModalTemplateName">Appointment Letter</div>
                </div>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="generateLetterForm" method="POST" action="">
                @csrf
                <div class="modal-body px-4 py-2">
                    
                    <!-- Select Employee -->
                    <div class="mb-3">
                        <label class="form-label fs-12 text-secondary mb-1">Select Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="genEmployeeSelect" class="form-select form-control-custom shadow-none" required>
                            <option value="">-- Choose Employee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code ?: 'EMP'.$emp->id }}) {{ $emp->department ? '• ' . $emp->department : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date of Issue -->
                    <div class="mb-3">
                        <label class="form-label fs-12 text-secondary mb-1">Date of Issue <span class="text-danger">*</span></label>
                        <input type="date" name="issued_date" class="form-control form-control-custom shadow-none" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <!-- Remarks / Reason (Optional) -->
                    <div class="mb-3">
                        <label class="form-label fs-12 text-secondary mb-1">Custom Notes / Remarks (Optional)</label>
                        <textarea name="remarks" rows="2" class="form-control form-control-custom shadow-none" placeholder="e.g. Issued on completion of probation"></textarea>
                    </div>

                    <!-- Checkboxes -->
                    <div class="form-check mb-2">
                        <input class="form-check-input shadow-none cursor-pointer" type="checkbox" name="save_to_docs" id="saveToDocs" value="1" checked>
                        <label class="form-check-label fs-12 text-dark cursor-pointer" for="saveToDocs">
                            Save copy in employee's document folder
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input shadow-none cursor-pointer" type="checkbox" name="send_email" id="sendEmail" value="1">
                        <label class="form-check-label fs-12 text-dark cursor-pointer" for="sendEmail">
                            Send copy to employee's registered email
                        </label>
                    </div>

                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none d-inline-flex align-items-center gap-1" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 5px; font-size: 13px; font-weight: 500; padding: 6px 20px;">
                        <i class="ri-download-2-line fs-14"></i> Generate & Download (.docx)
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL 4: EDIT LETTER TEMPLATE MODAL ================= -->
<div class="modal fade" id="editLetterModal" tabindex="-1" aria-labelledby="editLetterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="editLetterModalLabel">Edit Letter Template</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editLetterForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-2">
                    
                    <div class="mb-2">
                        <label class="form-label fs-12 text-secondary mb-1">Letter Name <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="editLetterTitle" class="form-control form-control-custom shadow-none w-100" required>
                    </div>

                    <div class="form-check form-switch mb-3 mt-2 d-flex align-items-center gap-2">
                        <input class="form-check-input shadow-none m-0 cursor-pointer" type="checkbox" name="is_offer_letter" id="editIsOffer" value="1">
                        <label class="form-check-label fs-13 text-dark cursor-pointer mb-0" for="editIsOffer">
                            This is an offer letter
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-12 text-secondary mb-1">Description</label>
                        <textarea name="description" id="editLetterDesc" rows="3" class="form-control form-control-custom shadow-none w-100"></textarea>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fs-12 text-secondary mb-1">Replace Template (Optional)</label>
                        <input type="file" name="template_file" class="form-control form-control-custom shadow-none" accept=".docx">
                    </div>
                    <div class="text-muted fs-11 mt-1">Leave empty to keep existing .docx template</div>

                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none d-inline-flex align-items-center gap-1" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 5px; font-size: 13px; font-weight: 500; padding: 6px 20px;">
                        <i class="ri-check-line fs-14"></i> Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL 5: READ HELP GUIDE ================= -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold" id="helpModalLabel">
                    <i class="ri-book-open-line text-success me-1"></i> HR Letters Guide
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-13 text-secondary p-4">
                <h6 class="fw-bold text-dark mb-2">How do dynamic HR letters work?</h6>
                <p>You can create customized letters (Appointment, Experience, Relieving, Warning, Offer Letters) in Microsoft Word (.docx) and embed dynamic field tags.</p>

                <h6 class="fw-bold text-dark mt-3 mb-2">Step-by-step Instructions:</h6>
                <ol class="ps-3 mb-3">
                    <li>Create or format your document in Microsoft Word (.docx).</li>
                    <li>Copy any dynamic field tags from the list on the right (such as <code>{employee_name}</code>, <code>{designation}</code>, <code>{joining_date}</code>).</li>
                    <li>Paste the tags into your Word template where you want real employee values to appear.</li>
                    <li>Click <strong>Add New</strong> and upload your .docx file.</li>
                    <li>To issue a letter, click <strong>Actions ▾ &rarr; Generate Letter</strong>, pick the employee, and the system instantly merges the data and produces the finished document.</li>
                </ol>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Copy field code to clipboard
    const copyBtns = document.querySelectorAll('.copy-field-btn');
    copyBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const code = this.getAttribute('data-code');
            if (!code) return;

            navigator.clipboard.writeText(code).then(() => {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = 'ri-check-line text-success fs-14';
                    setTimeout(() => {
                        icon.className = 'ri-file-copy-line fs-14';
                    }, 1200);
                }
            });
        });
    });

    // 2. Real-time Search Filter for Dynamic Fields
    const fieldSearchInput = document.getElementById('fieldSearchInput');
    if (fieldSearchInput) {
        fieldSearchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.dynamic-field-row');
            const groups = document.querySelectorAll('.field-group-section');

            rows.forEach(row => {
                const text = row.getAttribute('data-search') || '';
                row.style.display = text.includes(query) ? 'flex' : 'none';
            });

            // Hide empty group headers
            groups.forEach(group => {
                const visibleRows = group.querySelectorAll('.dynamic-field-row:not([style*="display: none"])');
                group.style.display = visibleRows.length > 0 ? 'block' : 'none';
            });
        });
    }

    // 3. Open Generate Modal Helper
    window.openGenerateModal = function(templateId, templateTitle) {
        const modal = new bootstrap.Modal(document.getElementById('generateLetterModal'));
        const form = document.getElementById('generateLetterForm');
        const nameDisplay = document.getElementById('genModalTemplateName');

        if (nameDisplay) nameDisplay.textContent = templateTitle;
        if (form) form.action = `/hr-management/letters/${templateId}/generate`;

        modal.show();
    };

    // 4. Open Edit Modal Helper
    window.openEditModal = function(templateId, title, desc, isOffer) {
        const modal = new bootstrap.Modal(document.getElementById('editLetterModal'));
        const form = document.getElementById('editLetterForm');
        const titleInput = document.getElementById('editLetterTitle');
        const descInput = document.getElementById('editLetterDesc');
        const offerInput = document.getElementById('editIsOffer');

        if (titleInput) titleInput.value = title;
        if (descInput) descInput.value = desc;
        if (offerInput) offerInput.checked = (isOffer === 1 || isOffer === true);
        if (form) form.action = `/hr-management/letters/${templateId}/update`;

        modal.show();
    };
});
</script>

@endsection
