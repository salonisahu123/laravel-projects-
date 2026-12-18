<style>
.fa {
    color: #fff;
}

.bg-soft-primary {
    background: #f0f4ff;
}

.bg-soft-success {
    background: #f3f9f4;
}

.bg-soft-info {
    background: #f3f8fc;
}

.bg-soft-warning {
    background: #fff8f0;
}

.hover-box {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.hover-box:hover {
    transform: translateY(-4px);
    border-color: rgba(0, 0, 0, 0.05);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
}

.icon-circle {
    width: 60px;
    height: 60px;
    line-height: 60px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}


/**/
  .report-header {
    background: #072643; /* same dark blue */
    padding: 35px 20px 30px;
    text-align: center;
    color: #fff;
  }

  .report-header h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
    letter-spacing: 1px;
    color:#fff;
  }

  .report-header h2 {
    font-size: 22px;
    font-weight: 600;
    margin: 5px 0 0;
    color:#fff;
  }

  .report-title {
    text-align: center;
    padding: 25px 0 10px;
  }

  .report-title h3 {
    font-size: 26px;
    font-weight: 700;
    margin: 0;
    letter-spacing: 1px;
    color:#072643;
  }

  .report-sub {
    text-align: center;
    font-size: 16px;
    font-weight: 500;
    margin-top: 8px;
    color:#000;
  }
  

  .report-sub span {
    margin: 0 40px;
  }
/**/
th {
    text-align: center !important;
    vertical-align: middle !important;
    font-weight: 600 !important;
    color: #000 !important;
    border: 1.5px solid #000 !important;
    padding: 6px 4px !important;
}


  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    text-align: left;
  }

  table, th, td {
    border: 1.5px solid #000;
      color: #000 !important;
  }

  th, td {
    padding: 6px 8px;
    vertical-align: top;
  }

  th {
    font-weight: 600;
    text-align: center;
  }

  .center {
    text-align: center;
  }
  
  .signature-section {
    margin-top: 40px;
    width: 100%;
    display: flex;
    justify-content: space-between;
    font-size: 16px;
}

.left-sign {
    text-align: left;
}

.right-sign {
    text-align: right;
}



/* PRINT ONLY FORMAT */
@media print {

    /* Repeat the REPORT HEADER on every page */
    .report-header {
        position: running(header);
    }

    @page {
        @top-center {
            content: element(header);
        }
        margin-top: 10px !important; /* Adjust to avoid overlapping */
    }

    /* Ensure table header repeats on every page */
    thead { 
        display: table-header-group !important;
    }

    tfoot { 
        display: table-footer-group !important;
    }

    /* Prevent elements from breaking */
    tr, td, th {
        page-break-inside: avoid !important;
    }

    /* Signature section stays only on last page */
    .signature-section {
        page-break-before: avoid;
        margin-top: 40px;
    }

}


/* =========================================================
   IPAD / TABLET RESPONSIVE
========================================================= */

@media only screen 
and (min-width: 768px) 
and (max-width: 1180px) {

    /* =====================================
       PAGE WRAPPER
    ===================================== */
    .container-fluid{
        padding-left:12px !important;
        padding-right:12px !important;
    }

    /* =====================================
       FILTER SECTION
    ===================================== */
    .card-body{
        padding:16px !important;
    }

    .card-title{
        font-size:22px !important;
    }

    .form-label{
        font-size:14px !important;
    }

    .form-control{
        font-size:14px !important;
        height:44px !important;
    }

    /* =====================================
       FILTER BUTTON
    ===================================== */
    .btn{
        font-size:14px !important;
        padding:10px 18px !important;
    }

    /* =====================================
       REPORT HEADER
    ===================================== */
    .report-header{
        padding:25px 15px !important;
    }

    .report-header h1{
        font-size:24px !important;
    }

    .report-header h2{
        font-size:18px !important;
    }

    .report-title h3{
        font-size:22px !important;
    }

    .report-sub{
        font-size:14px !important;
    }

    .report-sub span{
        margin:0 12px !important;
    }

    /* =====================================
       TABLE RESPONSIVE
    ===================================== */
    .table-responsive{
        overflow-x:auto !important;
        -webkit-overflow-scrolling: touch;
        border-radius:10px;
    }

    table{
        min-width:1000px !important;
    }

    th{
        font-size:13px !important;
        padding:8px 6px !important;
        white-space:nowrap;
    }

    td{
        font-size:13px !important;
        padding:8px 6px !important;
        white-space:nowrap;
    }

    /* =====================================
       SIGNATURE SECTION
    ===================================== */
    .signature-section{
        margin-top:30px !important;
        font-size:14px !important;
    }

    /* =====================================
       ROW GAP
    ===================================== */
    .row.g-4{
        gap:0px !important;
    }

    /* =====================================
       PRINT BUTTON AREA
    ===================================== */
    .d-flex.justify-content-end{
        justify-content:center !important;
    }

}

/* =========================================================
   SMALL IPAD / MINI
========================================================= */

@media only screen 
and (max-width: 820px){

    .col-md-4{
        width:100% !important;
    }

    .report-header h1{
        font-size:20px !important;
    }

    .report-header h2{
        font-size:16px !important;
    }

    .report-title h3{
        font-size:18px !important;
    }

    .report-sub{
        display:flex;
        flex-direction:column;
        gap:6px;
    }

    .report-sub span{
        margin:0 !important;
    }

    table{
        min-width:900px !important;
    }

}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>


@php $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? '')); @endphp

<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

        <x-header />
        <x-sidebar />

        <div class="page-wrapper">
            <div class="container-fluid">

                <div class="row mt-4 g-4">

                    <!-- Filter Form -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title mb-3">Patient Report Filter Data</h3>

                                <form action="" method="GET">
                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Report Type <span class="text-danger">*</span></label>
                                            <select name="report_type" class="form-control" required>
                                                <option value="">Select Report</option>
                                            
                                                <option value="patient_bg_register" 
                                                    {{ ($reportType == 'patient_bg_register') ? 'selected' : '' }}>
                                                    PATIENT BG  REGISTER
                                                </option>
                                            
                                                <option value="patient_du_test_register" 
                                                    {{ ($reportType == 'patient_du_test_register') ? 'selected' : '' }}>
                                                    PATIENT DU TEST REGISTER
                                                </option>
                                            
                                                <option value="cross_match_register" 
                                                    {{ ($reportType == 'cross_match_register') ? 'selected' : '' }}>
                                                    CROSS MATCH REGISTER
                                                </option>
                                            
                                                <option value="issue_register" 
                                                    {{ ($reportType == 'issue_register') ? 'selected' : '' }}>
                                                    ISSUE REGISTER
                                                </option>
                                            
                                            
                                                <option value="sample_discard_register" 
                                                    {{ ($reportType == 'sample_discard_register') ? 'selected' : '' }}>
                                                    SAMPLE DISCARD REGISTER
                                                </option>
                                                  <option value="patient_thalesemia_issue" 
                                                    {{ ($reportType == 'patient_thalesemia_issue') ? 'selected' : '' }}>
                                                    THALESEMIA ISSUE REGISTER
                                                </option>
                                            
                                                <option value="patient_return_to_stock_bag_report" 
                                                    {{ ($reportType == 'patient_return_to_stock_bag_report') ? 'selected' : '' }}>
                                                    PATIENT RETRUN TO STOCK BAG REGISTER
                                                </option>
                                            
                                                <!--<option value="reissue_labels" -->
                                                <!--    {{ ($reportType == 'reissue_labels') ? 'selected' : '' }}>-->
                                                <!--    REISSUE LABELS-->
                                                <!--</option>-->
                                            
                                                <!--<option value="return_to_stock" -->
                                                <!--    {{ ($reportType == 'return_to_stock') ? 'selected' : '' }}>-->
                                                <!--    RETURN TO STOCK-->
                                                <!--</option>-->
                                            
                                                <!--<option value="patient_history" -->
                                                <!--    {{ ($reportType == 'patient_history') ? 'selected' : '' }}>-->
                                                <!--    PATIENT HISTORY-->
                                                <!--</option>-->
                                            
                                                <!--<option value="issue_print_label" -->
                                                <!--    {{ ($reportType == 'issue_print_label') ? 'selected' : '' }}>-->
                                                <!--    ISSUE PRINT LABEL-->
                                                <!--</option>-->
                                            </select>

                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">From Date</label>
                                           <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">

                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">To Date</label>
                                           <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">

                                        </div>

                                        <div class="col-12 d-flex justify-content-end mt-3">
                                            <button type="submit" class="btn btn-primary px-4">
                                                <i class="fas fa-search"></i> Generate Report
                                            </button>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

@if($reportType == 'patient_bg_register')
    @include('report-analytics.patient-report.tables-patient-bg')
@endif

@if($reportType == 'patient_du_test_register')
    @include('report-analytics.patient-report.tables-patient-du')
@endif

@if($reportType == 'cross_match_register')
    @include('report-analytics.patient-report.tables-crossmatch')
@endif

@if($reportType == 'issue_register')
    @include('report-analytics.patient-report.tables-issue-register')
@endif

@if($reportType == 'sample_discard_register')
    @include('report-analytics.patient-report.tables-sample-discard')
@endif

@if($reportType == 'patient_thalesemia_issue')
    @include('report-analytics.patient-report.tables-patient-thalesemia')
@endif

@if($reportType == 'patient_return_to_stock_bag_report')
    @include('report-analytics.patient-report.table-patient-return')
@endif

                <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
            </div>
            <x-footer />
        </div>
    </div>

<script>
function printReport() {
    let printContent = document.getElementById("printArea").innerHTML;
    let originalContent = document.body.innerHTML;

    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;

    location.reload();
}
</script>

</body>
