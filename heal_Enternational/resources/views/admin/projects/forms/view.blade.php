
@extends('admin.layouts.app')

@section('title', 'Portal Draft Preview')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Forms', 'view_all') ||
    PermissionHelper::hasPermission('Forms', 'view_own')
)

@push('css')
<style>
    .form-preview-shell {
        max-width: 1120px;
        margin: 0 auto;
    }

    .preview-toolbar {
        border-radius: 12px;
    }

    .preview-paper {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 4px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        padding: 38px;
        margin-bottom: 25px;
    }

    .preview-document-header {
        text-align: center;
        border-bottom: 2px solid #1f2937;
        padding-bottom: 18px;
        margin-bottom: 25px;
    }

    .preview-document-header h3 {
        color: #1f2937;
        font-size: 22px;
        font-weight: 700;
        margin: 0;
    }

    .preview-document-header p {
        color: #6b7280;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .preview-meta {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 13px;
        color: #4b5563;
        margin-bottom: 24px;
    }

    .preview-section-title {
        background: #1f2937;
        color: #fff;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 25px;
    }

    .preview-info-table,
    .preview-scope-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .preview-info-table th,
    .preview-info-table td,
    .preview-scope-table th,
    .preview-scope-table td {
        border: 1px solid #dce3ea;
        padding: 10px;
        vertical-align: top;
        font-size: 13px;
    }

    .preview-info-table th {
        width: 30%;
        background: #f8fafc;
        color: #374151;
        font-weight: 600;
    }

    .preview-scope-table th {
        background: #f3f4f6;
        color: #374151;
        font-weight: 600;
        white-space: nowrap;
    }

    .preview-scope-table td {
        color: #374151;
    }

    .preview-file-btn {
        white-space: nowrap;
    }

    .preview-empty-file {
        color: #9ca3af;
        font-size: 12px;
    }

    .preview-footer {
        margin-top: 35px;
    }

    .preview-signature-box {
        border: 1px solid #dce3ea;
        min-height: 82px;
        padding: 12px;
        font-size: 13px;
    }

    .preview-note-box {
        background: #f8fafc;
        border: 1px solid #dce3ea;
        border-radius: 4px;
        padding: 12px;
        white-space: pre-line;
        font-size: 13px;
        color: #374151;
    }

    @media (max-width: 767px) {
        .preview-paper {
            padding: 20px;
        }

        .preview-meta {
            display: block;
        }

        .preview-meta div {
            margin-bottom: 6px;
        }

        .preview-scope-table {
            min-width: 780px;
        }
    }

    @media print {
        .no-print,
        .navbar,
        .sidebar,
        .footer,
        .breadcrumb,
        .page-header {
            display: none !important;
        }

        .content-wrapper {
            padding: 0 !important;
            margin: 0 !important;
        }

        .preview-paper {
            box-shadow: none;
            border: 0;
            padding: 0;
        }

        body {
            background: #fff !important;
        }
    }
</style>
@endpush

@section('content')

@php
    $data = is_array($form->form_data)
        ? $form->form_data
        : json_decode($form->form_data, true);

    $data = $data ?? [];

    $isEcProject = strtoupper(trim($form->project->project_type ?? '')) === 'EC';
    
   $isInfrastructureProject = $isEcProject &&
    (($form->project->ec_project_classification ?? '') === 'infrastructure');

    $developerFields = [
        'Name of the project & applicant',
        'Project proponent name along with complete postal address',
        'Type of the project',
        'T & CP permission along with approved Map',
        'All copy of Land-Ownership Documents',
        'Gram Panchayat / Nagar Nigam Building Permission',
        'Permission for Municipal Solid Waste disposal',
        'Permission for Municipal Water Supply',
        'Permission for disposal extra treated water',
        'Total Project Cost',
        'Detailed project report for each scheme',
        'Fire Safety Provision Details',
        'Fire station distance verification',
        'Demand Draft Details',
        'Authorization letter for Environment Consultant',
        'Company Letter Head',
        'Aadhar Card and PAN Card of Project Proponent',
    ];

    $architectFields = [
        'Complete total plot area description with floor/block wise B/UP area',
        'Project location map with coordinates',
        'Site layout Plan map',
        'Landscape map with area description',
        'Plumbing map with STP location details',
        'Car parking area statement and map',
        'Proposed Road width',
        'Proposed building drawing with section/elevation',
        'Proposed layout of percolation wells',
        'Location of STP / Recharge Pits / Water Tanks / MSW points',
        'Fire Tender Movement Plan',
        'Fire Fighting Maps for all blocks',
        'Traffic Circulation Layout Map',
        'Total Power Requirement & Consumption Load',
        'No. of D.G. Sets with specification',
        'D.G. Sets Location',
        'Structure and Earthquake Resistance Certificate',
        'Land contour plan map',
        'Soil Test Report',
        'Estimated construction period',
    ];

    $getRemarkValue = function ($scopeData, $index) {
        $value = $scopeData[$index] ?? null;

        if (is_array($value)) {
            return $value['remark'] ?? '-';
        }

        return $value ?: '-';
    };

    $getFileValue = function ($scopeData, $index) {
        $value = $scopeData[$index] ?? null;

        if (is_array($value)) {
            return $value['file'] ?? null;
        }

        return null;
    };

    $formTitle = strtoupper(str_replace('_', ' ', $form->form_type));

    $generatedDate = $form->generated_at
        ? \Carbon\Carbon::parse($form->generated_at)->format('d M Y h:i A')
        : '-';
@endphp

@include('admin.partials.breadcrumb', [
    'title' => 'Portal Draft Preview',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Projects', 'url' => route('admin.projects.index')],
        ['name' => 'Portal Draft Preview']
    ]
])

<div class="content-wrapper">

        @if(
            !$isEcProject ||
            ($form->form_type === 'form_1a' && !$isInfrastructureProject)
        )
        
            <div class="alert alert-danger">
                <i class="fa fa-ban"></i>
        
                @if(!$isEcProject)
                    Form 1 and Form 1A are only applicable for EC projects.
                @else
                    Form 1A is only applicable for EC Infrastructure Development projects.
                @endif
            </div>
        
        @else

        <div class="form-preview-shell">

            {{-- TOP ACTION BAR --}}
            <div class="card shadow-sm border-0 mb-3 preview-toolbar no-print">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                        <h5 class="mb-0">
                            <i class="fa fa-file-alt text-primary"></i>
                            Portal Draft Preview
                        </h5>

                        <small class="text-muted d-block">
                            {{ $formTitle }} Portal Draft — Version V{{ $form->version ?? 1 }}
                        </small>
                        
                        <small class="text-muted">
                            Internal preparation only. Final submission must be completed on the Ministry PARIVESH portal.
                        </small>
                     

                    </div>

                    <div class="d-flex gap-2 flex-wrap">

                        @if(PermissionHelper::hasPermission('Forms', 'edit_form'))
                            <a href="{{ route('admin.projects.forms.edit', $form->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i>
                                Edit
                            </a>
                        @endif

                        @if(PermissionHelper::hasPermission('Forms', 'download_form'))
                            <a href="{{ route('admin.projects.forms.pdf', $form->id) }}"
                               target="_blank"
                               class="btn btn-success btn-sm">
                                <i class="fa fa-file-pdf"></i>
                                Print / Save Draft
                            </a>
                        @endif

                        <a href="{{ route('admin.projects.show', $form->project_id) }}"
                           class="btn btn-dark btn-sm">
                            <i class="fa fa-arrow-left"></i>
                            Back To Project
                        </a>

                    </div>

                </div>
            </div>

            {{-- A4 STYLE DOCUMENT --}}
            <div class="preview-paper">

                <div class="preview-document-header">
                    <h3>{{ $formTitle }}</h3>
                    <p>Heal International — Environmental Compliance Project Form</p>
                </div>

                <div class="preview-meta">
                    <div>
                        <strong>Project:</strong>
                        {{ $data['project_name'] ?? '-' }}
                    </div>

                    <div>
                        <strong>Version:</strong>
                        V{{ $form->version ?? 1 }}
                    </div>

                    <div>
                        <strong>Generated:</strong>
                        {{ $generatedDate }}
                    </div>
                </div>

                {{-- BASIC PROJECT DETAILS --}}
                <div class="preview-section-title">
                    Basic Project Details
                </div>

                <div class="table-responsive">
                    <table class="preview-info-table">
                        <tbody>
                            <tr>
                                <th>Project Name</th>
                                <td>{{ $data['project_name'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Project Type</th>
                                <td>{{ $data['project_type'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Company Name</th>
                                <td>{{ $data['company_name'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Company Address</th>
                                <td>{{ $data['company_address'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>District / State</th>
                                <td>
                                    {{ $data['company_district'] ?? '-' }}
                                    /
                                    {{ $data['company_state'] ?? '-' }}
                                </td>
                            </tr>

                            <tr>
                                <th>CIN / GSTIN</th>
                                <td>
                                    CIN: {{ $data['company_cin'] ?? '-' }}
                                    <br>
                                    GSTIN: {{ $data['company_gstin'] ?? '-' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Industry Type</th>
                                <td>{{ $data['industry_type'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Client Name</th>
                                <td>{{ $data['client_name'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Client Contact</th>
                                <td>
                                    {{ $data['client_email'] ?? '-' }}
                                    <br>
                                    {{ $data['client_mobile'] ?? '-' }}
                                </td>
                            </tr>

                            <tr>
                                <th>PARIVESH Application ID</th>
                                <td>{{ $data['application_id_parivesh'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>MPPCB Application ID</th>
                                <td>{{ $data['application_id_mppcb'] ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Notes</th>
                                <td>
                                    <div class="preview-note-box">
                                        {{ $data['notes'] ?? '-' }}
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- FORM 1 --}}
                @if($form->form_type === 'form_1')

                    <div class="preview-section-title">
                        Form 1 — Developer Scope
                    </div>

                    <div class="table-responsive">
                        <table class="preview-scope-table">
                            <thead>
                                <tr>
                                    <th width="7%">S.No.</th>
                                    <th>Particular</th>
                                    <th width="36%">Remark</th>
                                    <th width="16%">File</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($developerFields as $index => $field)

                                    @php
                                        $remark = $getRemarkValue(
                                            $data['developer_scope'] ?? [],
                                            $index
                                        );

                                        $file = $getFileValue(
                                            $data['developer_scope'] ?? [],
                                            $index
                                        );
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $field }}</td>

                                        <td>{{ $remark }}</td>

                                        <td>
                                            @if($file)
                                                <a href="{{ asset($file) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-primary preview-file-btn no-print">
                                                    <i class="fa fa-eye"></i>
                                                    View
                                                </a>

                                                <span class="d-none d-print-inline">
                                                    {{ basename($file) }}
                                                </span>
                                            @else
                                                <span class="preview-empty-file">
                                                    No File
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif

                {{-- FORM 1A --}}
                @if($form->form_type === 'form_1a' && $isInfrastructureProject)

                    <div class="preview-section-title">
                        Form 1A — Architect Scope
                    </div>

                    <div class="table-responsive">
                        <table class="preview-scope-table">
                            <thead>
                                <tr>
                                    <th width="7%">S.No.</th>
                                    <th>Particular</th>
                                    <th width="36%">Remark</th>
                                    <th width="16%">File</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($architectFields as $index => $field)

                                    @php
                                        $remark = $getRemarkValue(
                                            $data['architect_scope'] ?? [],
                                            $index
                                        );

                                        $file = $getFileValue(
                                            $data['architect_scope'] ?? [],
                                            $index
                                        );
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $field }}</td>

                                        <td>{{ $remark }}</td>

                                        <td>
                                            @if($file)
                                                <a href="{{ asset($file) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-primary preview-file-btn no-print">
                                                    <i class="fa fa-eye"></i>
                                                    View
                                                </a>

                                                <span class="d-none d-print-inline">
                                                    {{ basename($file) }}
                                                </span>
                                            @else
                                                <span class="preview-empty-file">
                                                    No File
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif

                {{-- SIGNATURE --}}
                <div class="row preview-footer">
                    <div class="col-md-6 mb-3">
                        <div class="preview-signature-box">
                            <strong>Prepared By</strong>
                            <br><br>
                            Heal International
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="preview-signature-box">
                            <strong>Authorized Signature</strong>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    @endif

</div>

@endsection

@else

@section('content')
<div class="content-wrapper">
    <div class="alert alert-danger">
        <i class="fa fa-ban"></i>
        You do not have permission to view forms.
    </div>
</div>
@endsection

@endif

