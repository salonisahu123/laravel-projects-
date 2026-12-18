@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

$user = Auth::user();

if ($user && strtolower($user->is_admin) === 'staff') {
    // Staff → get Blood Bank admin user
    $getbloodbank = DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
            [str_replace(' ', '', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
        ->first();
} else {
    // Admin / Blood Bank → use own details
    $getbloodbank = $user;
}

if (!$getbloodbank && !empty($company)) {
    $getbloodbank = DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
            [str_replace(' ', '', strtolower($company))]
        )
        ->first();
}

$bloodBankName = $getbloodbank->blood_bank_name ?? ($checklist->blood_bank_name ?? 'Blood Bank');
$bloodBankAddress = $getbloodbank->address ?? '';
$bloodBankLicence = $getbloodbank->licence_no ?? '';
$bloodBankMobile = $getbloodbank->mobile ?? '';

// Inspector Name
$inspector = null;
if (!empty($checklist->user_id)) {
    $inspector = DB::table('users')->where('id', $checklist->user_id)->first();
}
$inspectorName = $inspector->name ?? ($checklist->user_name ?? ($user->name ?? 'N/A'));

// Camp details
$camp = DB::table('camps')
    ->where('camp_name', $checklist->camp_name)
    ->where(function($q) use ($company, $checklist) {
        $q->where('blood_bank_name', $company)
          ->orWhere('blood_bank_name', $checklist->blood_bank_name);
    })
    ->first();

$organiserName = $checklist->organiser_name ?? ($camp->organiser_name ?? 'N/A');
$inspectionDate = !empty($checklist->created_at) ? Carbon::parse($checklist->created_at)->format('d-m-Y h:i A') : date('d-m-Y');
$campDate = (!empty($camp) && !empty($camp->camp_date)) ? Carbon::parse($camp->camp_date)->format('d-m-Y') : '';
$campVenue = (!empty($camp) && !empty($camp->camp_address)) ? $camp->camp_address : '';
@endphp

<style>
/* ==========================================
   REPORT SCREEN STYLES
========================================== */
#printArea {
    width: 100%;
    background: #fff;
    font-family: Arial, Helvetica, sans-serif;
}

.report-header {
    background: #072643 !important;
    padding: 22px 20px 18px;
    text-align: center;
    color: #fff !important;
    border-radius: 6px 6px 0 0;
}

.report-header h1 {
    font-size: 24px !important;
    font-weight: 700 !important;
    margin: 0;
    letter-spacing: 0.5px;
    color: #fff !important;
}

.report-header h3 {
    font-size: 13px !important;
    font-weight: 500 !important;
    margin: 3px 0 0;
    line-height: 1.4 !important;
    color: #fff !important;
}

.report-title {
    text-align: center;
    padding: 15px 0 10px;
    background: #fff;
}

.report-title h3 {
    font-size: 19px !important;
    font-weight: 700 !important;
    margin: 0 0 12px 0;
    letter-spacing: 0.5px;
    color: #072643 !important;
    text-transform: uppercase;
}

/* Meta Information Box */
.report-meta-box {
    margin-bottom: 15px;
}

.report-meta-table {
    width: 100%;
    border-collapse: collapse;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    font-size: 13px;
}

.report-meta-table td {
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    color: #1e293b;
    vertical-align: middle;
}

.report-meta-table td strong {
    color: #072643;
    font-weight: 600;
}

/* Checklist Table */
.table-report {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.table-report th,
.table-report td {
    border: 1px solid #000 !important;
    padding: 7px 10px;
    font-size: 12.5px;
    color: #000;
}

.table-report th {
    background-color: #f2f2f2 !important;
    font-weight: 700 !important;
    text-align: center !important;
    vertical-align: middle !important;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 4px 14px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
    text-align: center;
    letter-spacing: 0.3px;
}

.status-yes {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.status-no {
    background-color: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

/* Signature Section */
.signature-section {
    margin-top: 45px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding: 10px 15px 15px;
}

.sign-box {
    text-align: center;
    width: 28%;
}

.sign-line {
    border-top: 1px solid #000;
    margin-bottom: 6px;
    width: 100%;
}

.sign-box strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #000;
}

.sign-box div {
    font-size: 11px;
    color: #475569;
    margin-top: 2px;
}

/* ==========================================
   PRINT MEDIA QUERY
========================================== */
@media print {
    @page {
        size: portrait;
        margin: 8mm 10mm;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        width: 100% !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Completely hide navigation, sidebar, topbar, footer, and buttons */
    .left-sidebar,
    aside.left-sidebar,
    aside,
    .topbar,
    header.topbar,
    header,
    .footer,
    footer.footer,
    footer,
    .navbar,
    .navbar-header,
    .navbar-brand,
    .page-breadcrumb,
    .breadcrumb,
    .card-title,
    .btn,
    button,
    input,
    label,
    .print-hide {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
    }

    /* Reset containers to full page */
    #main-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    #main-wrapper .page-wrapper,
    .page-wrapper {
        margin: 0 !important;
        margin-left: 0 !important;
        padding: 0 !important;
        padding-top: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        left: 0 !important;
    }

    .container-fluid,
    .row,
    .col-12,
    .card,
    .card-body {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: visible !important;
    }

    #printArea {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        overflow: visible !important;
    }

    .report-header {
        background: #072643 !important;
        color: #fff !important;
        padding: 14px 10px 10px !important;
        text-align: center !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        margin-bottom: 8px !important;
        border-radius: 0 !important;
    }

    .report-header h1 {
        font-size: 19px !important;
        font-weight: 700 !important;
        margin: 0 0 3px 0 !important;
        color: #fff !important;
    }

    .report-header h3 {
        font-size: 11px !important;
        font-weight: 500 !important;
        margin: 2px 0 !important;
        color: #fff !important;
        line-height: 1.3 !important;
    }

    .report-title {
        text-align: center !important;
        padding: 4px 0 !important;
        margin-bottom: 6px !important;
        background: #fff !important;
    }

    .report-title h3 {
        font-size: 15px !important;
        font-weight: 700 !important;
        margin: 0 0 6px 0 !important;
        color: #072643 !important;
    }

    .report-meta-table {
        width: 100% !important;
        border: 1px solid #000 !important;
        background: #fff !important;
        margin-bottom: 6px !important;
    }

    .report-meta-table td {
        padding: 4px 8px !important;
        font-size: 10px !important;
        border: 1px solid #000 !important;
        color: #000 !important;
    }

    .report-meta-table td strong {
        color: #000 !important;
    }

    .table-responsive {
        overflow: visible !important;
    }

    .table-report {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 4px !important;
    }

    .table-report th,
    .table-report td {
        border: 1px solid #000 !important;
        padding: 4px 6px !important;
        font-size: 10px !important;
        line-height: 1.2 !important;
        color: #000 !important;
    }

    .table-report th {
        background-color: #f2f2f2 !important;
        font-weight: 700 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .status-badge {
        padding: 0 !important;
        background: transparent !important;
        border: none !important;
        font-size: 10px !important;
        font-weight: 700 !important;
    }

    .status-yes {
        color: #1b5e20 !important;
    }

    .status-no {
        color: #b71c1c !important;
    }

    thead {
        display: table-header-group !important;
    }

    tr {
        page-break-inside: avoid !important;
    }

    .signature-section {
        display: flex !important;
        justify-content: space-between !important;
        margin-top: 25px !important;
        padding: 5px 10px !important;
        page-break-inside: avoid !important;
    }

    .sign-box strong {
        font-size: 10px !important;
    }

    .sign-box div {
        font-size: 9px !important;
    }
}
</style>

<body>

    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

        <x-header />
        <x-sidebar />

        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">

                                <!-- Screen Top Action Bar -->
                                <div class="d-flex justify-content-between align-items-center mb-3 print-hide">
                                    <h4 class="card-title mb-0 font-weight-bold text-dark">Pre Camp Site Inspection Report</h4>
                                    <div>
                                        <button type="button" class="btn btn-dark mr-2" onclick="printReport()">
                                            <i class="fa fa-print mr-1"></i> Print Report
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            <i class="fa fa-arrow-left mr-1"></i> Back
                                        </button>
                                    </div>
                                </div>

                                <!-- PRINT AREA START -->
                                <div id="printArea">

                                    <!-- Blood Bank Header -->
                                    <div class="report-header">
                                        <h1>{{ $bloodBankName }}</h1>
                                        <h3 style="color:#fff;">{{ $bloodBankAddress }}</h3>
                                        <h3 style="color:#fff;">License No. - {{ $bloodBankLicence }}</h3>
                                        <h3 style="color:#fff;">{{ $bloodBankMobile }}</h3>
                                    </div>

                                    <!-- Report Title & Metadata -->
                                    <div class="report-title">
                                        <h3>PRE CAMP SITE INSPECTION REPORT</h3>

                                        <div class="report-meta-box">
                                            <table class="report-meta-table">
                                                <tr>
                                                    <td style="width: 50%;">
                                                        <strong>Camp Name:</strong> {{ $checklist->camp_name }}
                                                    </td>
                                                    <td style="width: 50%;">
                                                        <strong>Inspection Date:</strong> {{ $inspectionDate }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <strong>Camp Organiser:</strong> {{ $organiserName }}
                                                    </td>
                                                    <td>
                                                        <strong>Inspected By:</strong> {{ $inspectorName }}
                                                    </td>
                                                </tr>
                                                @if(!empty($campVenue) || !empty($campDate))
                                                <tr>
                                                    <td>
                                                        <strong>Camp Venue:</strong> {{ $campVenue ?: 'N/A' }}
                                                    </td>
                                                    <td>
                                                        <strong>Camp Date:</strong> {{ $campDate ?: 'N/A' }}
                                                    </td>
                                                </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Facilities Table -->
                                    <div class="table-responsive">
                                        <table class="table-report">
                                            <thead>
                                                <tr>
                                                    <th style="width: 7%;">S.No</th>
                                                    <th style="width: 68%; text-align: left !important; padding-left: 12px;">Required Facility / Inspection Parameter</th>
                                                    <th style="width: 25%;">Available</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $facilities = [
                                                        1 => 'Sufficient area for conducting the Blood Donation Camp',
                                                        2 => 'Continuous & Uninterrupted Electrical supply for equipment used in the Camp',
                                                        3 => 'Adequate lighting for all the required activity',
                                                        4 => 'Ventilation (Window / Fan / Airconditioned)',
                                                        5 => 'Handwashing facility for Staff',
                                                        6 => 'Reliable Communication system to the central office of the Controller / Camp Organiser',
                                                        7 => 'Furniture & Equipment arranged in the available space',
                                                        8 => 'Refreshment facility for Donor & Staff',
                                                        9 => 'Facilities for medical examination of the Donor',
                                                        10 => 'Toilet Facility',
                                                        11 => 'Cleanliness',
                                                        12 => 'Proper disposal of waste : Dustbins',
                                                        13 => 'Total No of Beds',
                                                        14 => 'Total No. of Donor Expected',
                                                        15 => 'No. of Doctors & Hospitals available Near Location & Phone No',
                                                        16 => 'Voluntary Blood Donation Camp Occasion',
                                                    ];
                                                @endphp

                                                @foreach($facilities as $key => $label)
                                                <tr>
                                                    <td style="text-align: center;">{{ $key }}</td>
                                                    <td style="text-align: left; padding-left: 12px;">{{ $label }}</td>
                                                    <td style="text-align: center;">
                                                        @if($checklist->{'facility_'.$key})
                                                            <span class="status-badge status-yes">
                                                                <i class="fa fa-check mr-1"></i> Available
                                                            </span>
                                                        @else
                                                            <span class="status-badge status-no">
                                                                <i class="fa fa-times mr-1"></i> Not Available
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Signature Section -->
                                    <div class="signature-section">
                                        <div class="sign-box">
                                            <div class="sign-line"></div>
                                            <strong>Inspected By (Tech / Officer)</strong>
                                            <div>{{ $inspectorName }}</div>
                                        </div>
                                        <div class="sign-box">
                                            <div class="sign-line"></div>
                                            <strong>Camp Organiser / Representative</strong>
                                            <div>Signature & Stamp</div>
                                        </div>
                                        <div class="sign-box">
                                            <div class="sign-line"></div>
                                            <strong>Medical Officer / Blood Bank Incharge</strong>
                                            <div>Signature & Stamp</div>
                                        </div>
                                    </div>

                                </div>
                                <!-- PRINT AREA END -->

                                <!-- Bottom Action Buttons -->
                                <div class="row mt-4 print-hide">
                                    <div class="col-md-12 text-right">
                                        <button type="button" class="btn btn-dark mr-2" onclick="printReport()">
                                            <i class="fa fa-print mr-1"></i> Print Report
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            <i class="fa fa-arrow-left mr-1"></i> Back
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <x-footer />

        </div>

    </div>

<script>
function printReport() {
    window.print();
}
</script>

</body>
