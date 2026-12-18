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
                                <h3 class="card-title mb-3">Component Report Filter Data</h3>

                                <form action="" method="GET">
                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Report Type <span class="text-danger">*</span></label>
                                        <select name="report_type" class="form-control" required>
    <option value="">Select Report</option>

    <!--<option value="product_label" -->
    <!--    {{ ($reportType == 'product_label') ? 'selected' : '' }}>-->
    <!--    PRODUCT LABEL-->
    <!--</option>-->

    <option value="component_preparation" 
        {{ ($reportType == 'component_preparation') ? 'selected' : '' }}>
        COMPONENT PREPARATION REGISTER
    </option>

    <option value="component_discard_register" 
        {{ ($reportType == 'component_discard_register') ? 'selected' : '' }}>
        COMPONENT DISCARD REGISTER
    </option>

    <option value="component_master_register" 
        {{ ($reportType == 'component_master_register') ? 'selected' : '' }}>
        MASTER REGISTER
    </option>

    <option value="autoclave_register" 
        {{ ($reportType == 'autoclave_register') ? 'selected' : '' }}>
        AUTOCLAVE REGISTER
    </option>

    <option value="bio_medical_discard_register" 
        {{ ($reportType == 'bio_medical_discard_register') ? 'selected' : '' }}>
        BIO MEDICAL DISCARD REGISTER
    </option>

    <option value="daily_stock_register" 
        {{ ($reportType == 'daily_stock_register') ? 'selected' : '' }}>
        DAILY STOCK REPORT SUMMARY
    </option>

<option value="daily_stock_details" 
        {{ ($reportType == 'daily_stock_details') ? 'selected' : '' }}>
        DAILY STOCK SUMMARY DETAILS
    </option>
    <option value="daily_cash_report" 
        {{ ($reportType == 'daily_cash_report') ? 'selected' : '' }}>
          SBTC REPORT
    </option>
     <option value="c1_daily_stock_near_to_expiry_report" 
                                                    {{ ($reportType == 'c1_daily_stock_near_to_expiry_report') ? 'selected' : '' }}>
                                                    NEAR EXPIRY REPORTS
                                                </option>

    <!--<option value="stock_verify" -->
    <!--    {{ ($reportType == 'stock_verify') ? 'selected' : '' }}>-->
    <!--    STOCK VERIFY-->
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

@if($reportType == 'component_preparation')
    @include('report-analytics.component-report.tables-component_preparation')
@endif

@if($reportType == 'component_discard_register')
    @include('report-analytics.component-report.tables-component_discard_register')
@endif

@if($reportType == 'component_master_register')
    @include('report-analytics.component-report.tables-component_master_register')
@endif

@if($reportType == 'autoclave_register')
    @include('report-analytics.component-report.tables-autoclave_register')
@endif

@if($reportType == 'bio_medical_discard_register')
    @include('report-analytics.component-report.tables-bio_medical_discard_register')
@endif

@if($reportType == 'daily_stock_register')
    @include('report-analytics.component-report.tables-daily_stock_register')
@endif
@if($reportType == 'daily_stock_details')
    @include('report-analytics.component-report.tables-daily-stock-details')
@endif

@if($reportType == 'sample_discard_register')
    @include('report-analytics.patient-report.tables-sample-discard')
@endif

@if($reportType == 'daily_cash_report')
    @include('report-analytics.component-report.table-daily-cash-report')
@endif

@if($reportType == 'c1_daily_stock_near_to_expiry_report')
    @include('report-analytics.Counter-report.table-counter-report')
@endif


            
                <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
                <x-footer />

            </div>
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
