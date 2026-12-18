<style>
/* Fix table bottom border issue */
.table > :not(:last-child) > :last-child > * {
    border-bottom-color: #040c14 !important;
}

/* Icon color */
.fa {
   color: #fff;
}

/* ============================= */
/* DataTable Top Section Design */
/* ============================= */

.dataTables_wrapper .dt-buttons {
    float: left;
    margin-bottom: 15px;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
    margin-bottom: 15px;
}

.dataTables_wrapper .dataTables_filter label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

/* Clear float */
.dataTables_wrapper .row::after {
    content: "";
    display: block;
    clear: both;
}

/* ============================= */
/* Export Buttons Design */
/* ============================= */

.dt-button {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
    color: #fff !important;
    border: 1px solid #00acc1 !important;
    padding: 7px 16px !important;
    margin-right: 6px !important;
    border-radius: 6px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.dt-button:hover {
    background: linear-gradient(135deg, #0097a7, #007c91) !important;
    color: #fff !important;
}

/* ============================= */
/* Search Box */
/* ============================= */

.dataTables_filter input {
    border: 1px solid #ced4da !important;
    border-radius: 6px !important;
    padding: 6px 10px !important;
    height: 38px;
}

/* ============================= */
/* Entries Dropdown */
/* ============================= */

.dataTables_length select {
    border: 1px solid #ced4da !important;
    border-radius: 6px !important;
    padding: 4px 8px !important;
}

/* ==========================================
   REPORT HEADER & TITLE STYLES (SCREEN)
========================================== */
.report-header {
    background: #072643 !important;
    padding: 25px 20px 20px;
    text-align: center;
    color: #fff !important;
    border-radius: 6px 6px 0 0;
}

.report-header h1 {
    font-size: 26px !important;
    font-weight: 700 !important;
    margin: 0;
    letter-spacing: 1px;
    color: #fff !important;
}

.report-header h3 {
    font-size: 14px !important;
    font-weight: 500 !important;
    margin: 4px 0 0;
    line-height: 1.4 !important;
    color: #fff !important;
}

.report-title {
    text-align: center;
    padding: 15px 0 10px;
    background: #fff;
}

.report-title h3 {
    font-size: 22px !important;
    font-weight: 700 !important;
    margin: 0;
    letter-spacing: 1px;
    color: #072643 !important;
}

.report-sub {
    text-align: center;
    font-size: 14px !important;
    font-weight: 600 !important;
    margin-top: 6px;
    color: #333 !important;
}

.report-sub span {
    margin: 0 25px;
}

.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

.table-report {
    width: 100%;
    border-collapse: collapse;
}

.table-report th,
.table-report td {
    padding: 6px 8px;
    font-size: 13px;
    border: 1px solid #000 !important;
    color: #000 !important;
}

.table-report th {
    background-color: #f2f2f2 !important;
    font-weight: 600 !important;
    text-align: center !important;
    vertical-align: middle !important;
}

.signature-section {
    margin-top: 30px;
    width: 100%;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    padding: 15px 10px 10px;
}

.signature-section strong {
    font-size: 13px !important;
    font-weight: 600 !important;
}

/* ============================= */
/* Responsive */
/* ============================= */

@media (max-width: 768px) {
    .dataTables_wrapper .dt-buttons,
    .dataTables_wrapper .dataTables_filter {
        float: none;
        width: 100%;
        text-align: left;
    }

    .dataTables_wrapper .dataTables_filter {
        margin-top: 10px;
    }

    .dataTables_wrapper .dataTables_filter label {
        width: 100%;
    }

    .dataTables_filter input {
        width: 100% !important;
    }
}

/* Fix overlapping/collapsing columns when there is no data */
html body table { table-layout: auto !important; }
html body table th { white-space: normal !important; }

/* ==========================================
   PRINT MEDIA QUERY
========================================== */
@media print {
    @page {
        size: landscape;
        margin: 8mm;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        width: 100% !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Completely hide sidebar, topbar, footer, and navigation */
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
    .dataTables_filter,
    .dataTables_length,
    .dataTables_paginate,
    .dataTables_info,
    .dt-buttons,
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

    /* Reset page containers to full width with zero margin/padding */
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

    /* Print Area styling */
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
        padding: 20px 15px 15px !important;
        text-align: center !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        margin-bottom: 10px !important;
        border-radius: 0 !important;
    }

    .report-header h1 {
        font-size: 24px !important;
        font-weight: 700 !important;
        margin: 0 0 4px 0 !important;
        color: #fff !important;
        letter-spacing: 0.5px;
    }

    .report-header h3 {
        font-size: 13px !important;
        font-weight: 500 !important;
        margin: 2px 0 !important;
        color: #fff !important;
        line-height: 1.3 !important;
    }

    .report-title {
        text-align: center !important;
        padding: 8px 0 !important;
        margin-bottom: 12px !important;
        background: #fff !important;
    }

    .report-title h3 {
        font-size: 20px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        color: #072643 !important;
        letter-spacing: 0.5px;
    }

    .report-sub {
        text-align: center !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        margin-top: 4px !important;
        color: #000 !important;
    }

    .report-sub span {
        margin: 0 20px !important;
    }

    .table-responsive-print {
        width: 100% !important;
        overflow: visible !important;
        border: none !important;
    }

    .table-report,
    #zero_configg {
        width: 100% !important;
        min-width: 100% !important;
        border-collapse: collapse !important;
        table-layout: auto !important;
        margin-top: 5px !important;
    }

    #zero_configg th,
    #zero_configg td {
        border: 1px solid #000 !important;
        padding: 4px 6px !important;
        font-size: 12px !important;
        color: #000 !important;
        text-align: center !important;
        vertical-align: middle !important;
        line-height: 1.25 !important;
        word-break: break-word !important;
    }

    #zero_configg th {
        background-color: #f2f2f2 !important;
        font-weight: 700 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    #zero_configg a {
        color: #000 !important;
        text-decoration: none !important;
        font-weight: 500 !important;
    }

    thead {
        display: table-header-group !important;
    }

    tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .signature-section {
        display: flex !important;
        justify-content: space-between !important;
        margin-top: 35px !important;
        padding: 10px 15px !important;
        page-break-inside: avoid !important;
        font-size: 13px !important;
    }

    .signature-section strong {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #000 !important;
    }
}
</style>

@php
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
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

$bloodBankName = $getbloodbank->blood_bank_name ?? ($user->blood_bank_name ?? 'Blood Bank');
$bloodBankAddress = $getbloodbank->address ?? ($user->address ?? '');
$bloodBankLicence = $getbloodbank->licence_no ?? ($user->licence_no ?? '');
$bloodBankMobile = $getbloodbank->mobile ?? ($user->mobile ?? '');
@endphp

<body>

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <x-header />
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <x-sidebar />
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
   
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- basic table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center mb-3 print-hide">
                                    <h4 class="card-title mb-0" style="font-weight:600 !important; font-size:1.2rem !important;">
                                        Patient Disease Registration
                                    </h4>
                                    <div>
                                        <a href="{{ route('patient-disease-registrations.create', $company) }}" class="btn btn-danger mr-2">
                                            + Add Patient Disease
                                        </a>
                                        <button class="btn btn-dark" onclick="printReport()">
                                            <i class="fa fa-print"></i> Print Report
                                        </button>
                                    </div>
                                </div>

                                <!-- Date Filters -->
                                <div class="row mb-3 print-hide">
                                    <div class="col-md-3">
                                        <label>From Date</label>
                                        <input type="date" id="fromDate" class="form-control">
                                    </div>

                                    <div class="col-md-3">
                                        <label>To Date</label>
                                        <input type="date" id="toDate" class="form-control">
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end">
                                        <button id="filterBtn" class="btn btn-primary mr-2">
                                            Filter
                                        </button>
                                        <button id="resetBtn" class="btn btn-secondary">
                                            Reset
                                        </button>
                                    </div>
                                </div>

                                <!-- PRINT AREA START -->
                                <div id="printArea">

                                    <div class="report-header">
                                        <h1>{{ $bloodBankName }}</h1>
                                        <h3 style="color:white">{{ $bloodBankAddress }}</h3>
                                        <h3 style="color:white">License No. - {{ $bloodBankLicence }}</h3>
                                        <h3 style="color:white">{{ $bloodBankMobile }}</h3>
                                    </div>

                                    <div class="report-title">
                                        <h3>PATIENT DISEASE REGISTRATION</h3>
                                        <div class="report-sub">
                                            <span id="printFromDate">From - All</span>
                                            <span id="printToDate">To - All</span>
                                        </div>
                                    </div>

                                    <div class="table-responsive-print">
                                        <table id="zero_configg" class="table table-striped table-bordered table-report no-wrap">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">S.No.</th>
                                                    <th>Full Name</th>
                                                    <th>Age</th>
                                                    <th>Hospital Name</th>
                                                    <th>Mobile</th>
                                                    <th>Disease Name</th>
                                                    <th>Registration Date</th>
                                                    <th class="print-hide">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($patients as $key => $patient)
                                                @php
                                                    $rawDate = $patient->date ?? $patient->created_at;
                                                    $filterDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('Y-m-d') : '';
                                                    $displayDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d M Y, h:i A') : 'N/A';
                                                    $ageText = $patient->age ? ($patient->age . ' ' . ($patient->age_unit ?? 'Yrs')) : 'N/A';
                                                @endphp
                                                <tr>
                                                    <td style="text-align:center;">{{ ++$key }}</td>
                                                    <td style="text-align:left">
                                                        <a href="{{ route('patient-disease-registrations.show', [$company, $patient->id]) }}">
                                                            {{ trim($patient->first_name . ' ' . ($patient->middle_name ? $patient->middle_name . ' ' : '') . $patient->last_name) }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;">{{ $ageText }}</td>
                                                    <td style="text-align:center;">{{ $patient->hospital_name ?? 'N/A' }}</td>
                                                    <td style="text-align:center;">{{ $patient->mobile ?? 'N/A' }}</td>
                                                    <td style="text-align:center;">
                                                        <span class="badge badge-primary" style="font-size: 12px; padding: 5px 8px;">
                                                            {{ ucfirst(strtolower($patient->disease_name ?? '')) }}
                                                        </span>
                                                    </td>
                                                    <td style="text-align:center;" class="reg-date" data-date="{{ $filterDate }}">
                                                        {{ $displayDate }}
                                                    </td>
                                                    <td class="print-hide" style="text-align:center;">
                                                        <a href="{{ route('patient-disease-registrations.edit', [$company, $patient->id]) }}">
                                                            <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </a>

                                                        <form action="{{ route('patient-disease-registrations.destroy', [$company, $patient->id]) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Delete Record" onclick="return confirm('Are you sure you want to delete this record?')">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="signature-section">
                                        <div class="left-sign">
                                            <strong>Sign of Tech Sup/Tech :</strong> ______________________
                                        </div>

                                        <div class="right-sign">
                                            <strong>Sign of MO/BTO :</strong> ______________________
                                        </div>
                                    </div>

                                </div>
                                <!-- PRINT AREA END -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <x-footer />
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->

<!-- ============================= -->
<!-- DataTables CSS -->
<!-- ============================= -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

<!-- ============================= -->
<!-- DataTables JS & Buttons -->
<!-- ============================= -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif

<script>
// Date Range Filter
$.fn.dataTable.ext.search.push(
    function(settings, data, dataIndex) {
        var fromDate = $('#fromDate').val();
        var toDate = $('#toDate').val();

        if (!fromDate && !toDate) {
            return true;
        }

        var rowNode = settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
        var dateAttr = rowNode ? $(rowNode).find('.reg-date').attr('data-date') : null;
        var dateStr = dateAttr || data[6];

        if (!dateStr || dateStr.trim() === 'N/A' || dateStr.trim() === '') {
            return false;
        }

        var tableDate = new Date(dateStr);
        if (isNaN(tableDate.getTime())) {
            return true;
        }

        var from = fromDate ? new Date(fromDate) : null;
        var to = toDate ? new Date(toDate) : null;

        if (to) {
            to.setHours(23, 59, 59, 999);
        }

        if (
            (from === null && to === null) ||
            (from === null && tableDate <= to) ||
            (from <= tableDate && to === null) ||
            (from <= tableDate && tableDate <= to)
        ) {
            return true;
        }

        return false;
    }
);

function updatePrintDates() {
    var fromDate = $('#fromDate').val();
    var toDate = $('#toDate').val();

    var fromText = 'All';
    var toText = 'All';

    if (fromDate) {
        var dFrom = new Date(fromDate);
        if (!isNaN(dFrom.getTime())) {
            fromText = ('0' + dFrom.getDate()).slice(-2) + '-' + ('0' + (dFrom.getMonth() + 1)).slice(-2) + '-' + dFrom.getFullYear();
        } else {
            fromText = fromDate;
        }
    }
    if (toDate) {
        var dTo = new Date(toDate);
        if (!isNaN(dTo.getTime())) {
            toText = ('0' + dTo.getDate()).slice(-2) + '-' + ('0' + (dTo.getMonth() + 1)).slice(-2) + '-' + dTo.getFullYear();
        } else {
            toText = toDate;
        }
    }

    $('#printFromDate').text('From - ' + fromText);
    $('#printToDate').text('To - ' + toText);
}

function printReport() {
    updatePrintDates();

    if ($.fn.DataTable.isDataTable('#zero_configg')) {
        var table = $('#zero_configg').DataTable();
        var oldLen = table.page.len();

        // Temporarily display all rows matching current filter for printing
        table.page.len(-1).draw();

        setTimeout(function () {
            window.print();
            setTimeout(function () {
                // Restore previous pagination
                table.page.len(oldLen).draw();
            }, 500);
        }, 300);
    } else {
        window.print();
    }
}

window.addEventListener('beforeprint', function () {
    updatePrintDates();
    if ($.fn.DataTable.isDataTable('#zero_configg')) {
        var table = $('#zero_configg').DataTable();
        window._savedPageLen = table.page.len();
        table.page.len(-1).draw();
    }
});

window.addEventListener('afterprint', function () {
    if ($.fn.DataTable.isDataTable('#zero_configg') && window._savedPageLen !== undefined) {
        var table = $('#zero_configg').DataTable();
        table.page.len(window._savedPageLen).draw();
    }
});

$(document).ready(function () {
    var table = $('#zero_configg').DataTable({
        destroy: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                exportOptions: {
                    columns: ':not(.print-hide)',
                    modifier: {
                        search: 'applied'
                    }
                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: ':not(.print-hide)',
                    modifier: {
                        search: 'applied'
                    }
                }
            },
            {
                extend: 'print',
                text: '<i class="fa fa-print"></i> Print Report',
                className: 'btn btn-dark',
                action: function (e, dt, node, config) {
                    printReport();
                }
            }
        ]
    });

    // Update print dates on date input change
    $('#fromDate, #toDate').on('change', updatePrintDates);

    // Filter button
    $('#filterBtn').on('click', function () {
        table.draw();
        updatePrintDates();
    });

    // Reset button
    $('#resetBtn').on('click', function () {
        $('#fromDate').val('');
        $('#toDate').val('');
        table.draw();
        updatePrintDates();
    });

    updatePrintDates();
});
</script>

</body>
