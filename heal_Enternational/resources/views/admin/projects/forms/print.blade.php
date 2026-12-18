<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ strtoupper(str_replace('_',' ',$form->form_type)) }} Portal Draft</title>

    <style>
        body{font-family:Arial,sans-serif;font-size:13px;color:#111;padding:25px;}
        .top{text-align:center;border-bottom:2px solid #111;padding-bottom:12px;margin-bottom:20px;}
        .top h2{margin:0;font-size:22px;}
        .top p{margin:5px 0 0;color:#555;}
        .meta{display:flex;justify-content:space-between;margin-bottom:15px;font-size:12px;color:#555;}
        .section-title{background:#111;color:#fff;padding:9px 12px;font-weight:bold;margin:20px 0 0;}
        table{width:100%;border-collapse:collapse;margin-bottom:18px;}
        th,td{border:1px solid #ccc;padding:8px;vertical-align:top;}
        th{background:#f3f3f3;text-align:left;}
        .small{font-size:12px;color:#555;}
        .no-print{float:right;margin-bottom:15px;}
        @media print{
            .no-print{display:none;}
            body{padding:10px;}
        }
        .no-print {
    max-width: 210mm;
    margin: 18px auto;
    text-align: right;
}

.print-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    background: linear-gradient(135deg, #1f2937, #374151);
    color: #ffffff;
    padding: 10px 16px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(31, 41, 55, 0.22);
    transition: all 0.2s ease;
}

.print-btn:hover {
    background: linear-gradient(135deg, #111827, #1f2937);
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(31, 41, 55, 0.28);
}

.print-btn:active {
    transform: translateY(0);
    box-shadow: none;
}

.print-icon {
    font-size: 15px;
    line-height: 1;
}
    </style>
</head>
<body>
    
@php
    $isEcProject = strtoupper(trim($form->project->project_type ?? '')) === 'EC';

    $isInfrastructureProject = $isEcProject &&
        (($form->project->ec_project_classification ?? '') === 'infrastructure');
@endphp


<div class="no-print">
    <button type="button" class="print-btn" onclick="window.print()">
        <span class="print-icon">🖨</span>
        Print / Save Portal Draft
    </button>
</div>

@if(
    !$isEcProject ||
    ($form->form_type === 'form_1a' && !$isInfrastructureProject)
)

    <div class="top">
        @if(!$isEcProject)
            <h2>FORMS NOT APPLICABLE</h2>
            <p>Form 1 and Form 1A are only applicable for EC projects.</p>
        @else
            <h2>FORM 1A NOT APPLICABLE</h2>
            <p>Form 1A is only applicable for EC Infrastructure Development projects.</p>
        @endif
    </div>

@else


@php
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

    function remarkValue($data, $scope, $index) {
        $value = $data[$scope][$index] ?? null;
        if (is_array($value)) {
            return $value['remark'] ?? '-';
        }
        return $value ?: '-';
    }

    function fileValue($data, $scope, $index) {
        $value = $data[$scope][$index] ?? null;
        if (is_array($value)) {
            return $value['file'] ?? null;
        }
        return null;
    }

@endphp

<div class="top">
    <h2>{{ strtoupper(str_replace('_',' ',$form->form_type)) }} Portal Draft</h2>

    <p>Heal International — Internal Portal Draft for PARIVESH Submission</p>

    <p class="small">
        This is an internal preparation draft. Final Form 1 / Form 1A must be completed and submitted on the Ministry PARIVESH portal.
    </p>
</div>

<div class="meta">
    <div>Version: V{{ $form->version ?? 1 }}</div>
    <div>Generated: {{ $form->generated_at ?? '-' }}</div>
</div>

<div class="section-title">Basic Project Details</div>
<table>
    <tr>
        <th width="30%">Project Name</th>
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
        <td>{{ $data['company_district'] ?? '-' }} / {{ $data['company_state'] ?? '-' }}</td>
    </tr>
    <tr>
        <th>CIN</th>
        <td>{{ $data['company_cin'] ?? '-' }}</td>
    </tr>
    <tr>
        <th>GSTIN</th>
        <td>{{ $data['company_gstin'] ?? '-' }}</td>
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
        <th>Client Email</th>
        <td>{{ $data['client_email'] ?? '-' }}</td>
    </tr>
    <tr>
        <th>Client Mobile</th>
        <td>{{ $data['client_mobile'] ?? '-' }}</td>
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
        <td>{{ $data['notes'] ?? '-' }}</td>
    </tr>
</table>

@if($form->form_type == 'form_1')

<div class="section-title">Form 1 - Developers Scope</div>
<table>
    <thead>
        <tr>
            <th width="7%">S.No.</th>
            <th>Particular</th>
            <th width="35%">Remark</th>
            <th width="18%">File</th>
        </tr>
    </thead>
    <tbody>
        @foreach($developerFields as $index => $field)
            @php
                $file = fileValue($data, 'developer_scope', $index);
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $field }}</td>
                <td>{{ remarkValue($data, 'developer_scope', $index) }}</td>
                <td>
                    @if($file)
                        Uploaded
                        <br>
                        <span class="small">{{ basename($file) }}</span>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endif


@if($form->form_type === 'form_1a' && $isInfrastructureProject)


<div class="section-title">Form 1A - Architect Scope</div>
<table>
    <thead>
        <tr>
            <th width="7%">S.No.</th>
            <th>Particular</th>
            <th width="35%">Remark</th>
            <th width="18%">File</th>
        </tr>
    </thead>
    <tbody>
        @foreach($architectFields as $index => $field)
            @php
                $file = fileValue($data, 'architect_scope', $index);
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $field }}</td>
                <td>{{ remarkValue($data, 'architect_scope', $index) }}</td>
                <td>
                    @if($file)
                        Uploaded
                        <br>
                        <span class="small">{{ basename($file) }}</span>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endif

<br><br>

<table>
    <tr>
        <th width="50%">Prepared By</th>
        <th width="50%">Authorized Signature</th>
    </tr>
    <tr>
        <td style="height:60px;">Heal International</td>
        <td></td>
    </tr>
</table>

@endif

</body>
</html>