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
                                <h3 class="card-title mb-3">MIS Report Filter Data</h3>

                                <form action="" method="GET">
                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Report Type <span class="text-danger">*</span></label>
                                            
                                            <select name="report_type" class="form-control" required>
    <option value="">Select Report</option>
    
     <!--<option value="tables_bill_receipt" -->
    <!--    {{ ($reportType == 'tables_bill_receipt') ? 'selected' : '' }}>-->
    <!--BILL RECEIPT-->
    <!--</option>-->

    <!--<option value="tables_bill_refund" -->
    <!--    {{ ($reportType == 'tables_bill_refund') ? 'selected' : '' }}>-->
    <!-- BILL REFUND-->
    <!--</option>-->

    <!--<option value="tables_cash_voucher" -->
    <!--    {{ ($reportType == 'tables_cash_voucher') ? 'selected' : '' }}>-->
    <!--    CASH VOUCHER-->
    <!--</option>-->

    <!--<option value="tables_mis_periodic_cash_report" {{ ($reportType == 'tables_mis_periodic_cash_report') ? 'selected' : '' }}>MIS PERIODIC CASH REPORT</option>-->

    <option value="tables_total_bags_collected" {{ ($reportType == 'tables_total_bags_collected') ? 'selected' : '' }}>
        TOTAL BAGS COLLECTED
    </option>

    <option value="tables_total_component_prepared" {{ ($reportType == 'tables_total_component_prepared') ? 'selected' : '' }}>
        TOTAL COMPONENT PREPARED
    </option>

    <option value="tables_total_component_discard" {{ ($reportType == 'tables_total_component_discard') ? 'selected' : '' }}>
        TOTAL COMPONENT DISCARDED
    </option>
    <!-- <option value="sbtc_report" {{ ($reportType == 'sbtc_report') ? 'selected' : '' }}>
        SBTC REPORT
    </option> -->
    <option value="eraktkosh_report" {{ ($reportType == 'eraktkosh_report') ? 'selected' : '' }}>
         ERAKTKOSH REPORT
    </option>
    
    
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
                                       <div class="col-md-4" id="component" style="display:none;">

    <label class="form-label fw-bold">Component</label>

    <select class="form-control" id="componentSerach" name="component">

        <option value="">-- Select Component --</option>

        <option value="PRBC"      {{ request('component') == 'PRBC' ? 'selected' : '' }}>PRBC</option>
        <option value="WHB"       {{ request('component') == 'WHB' ? 'selected' : '' }}>WHB</option>
        <option value="SDP"       {{ request('component') == 'SDP' ? 'selected' : '' }}>SDP</option>
        <option value="SDP-1"     {{ request('component') == 'SDP-1' ? 'selected' : '' }}>SDP-1</option>
        <option value="SDP-2"     {{ request('component') == 'SDP-2' ? 'selected' : '' }}>SDP-2</option>
        <option value="COV-CVP"   {{ request('component') == 'COV-CVP' ? 'selected' : '' }}>COV-CVP</option>
        <option value="COV-CVP-1" {{ request('component') == 'COV-CVP-1' ? 'selected' : '' }}>COV-CVP-1</option>
        <option value="COV-CVP-2" {{ request('component') == 'COV-CVP-2' ? 'selected' : '' }}>COV-CVP-2</option>
        <option value="PRP"       {{ request('component') == 'PRP' ? 'selected' : '' }}>PRP</option>
        <option value="RDP"       {{ request('component') == 'RDP' ? 'selected' : '' }}>RDP</option>
        <option value="FFP"       {{ request('component') == 'FFP' ? 'selected' : '' }}>FFP</option>
        <option value="LD-PRBC"   {{ request('component') == 'LD-PRBC' ? 'selected' : '' }}>LD-PRBC</option>

    </select>
</div>

<div class="col-md-4" id="bagTypeWrapper" style="display:none;"> 
<label class="form-label fw-bold">Bag Type</label> 
<!--<select class="form-control" id="bag_type" name="bag_type"> -->
<!--<option value="">-- Select --</option>-->
<!--<option value="SDP_250">SDP 250</option>-->
<!--<option value="SINGLE_350">Single 350</option>-->
<!--<option value="DS_350">DS 350</option> -->
<!--<option value="DS_450">DS 450</option>-->
<!--<option value="TBS_350">TBS 350</option> -->
<!--<option value="TBS_450">TBS 450</option> -->
<!--<option value="QBS_350">QBS 350</option> -->
<!--<option value="QBS_450">QBS 450</option> </select>-->
<select class="form-control" id="bag_type" name="bag_type">
    <option value="">-- Select --</option>

    <option value="SDP_250"
        {{ request('bag_type') == 'SDP_250' ? 'selected' : '' }}>
        SDP 250
    </option>

    <option value="SINGLE_350"
        {{ request('bag_type') == 'SINGLE_350' ? 'selected' : '' }}>
        Single 350
    </option>

    <option value="DS_350"
        {{ request('bag_type') == 'DS_350' ? 'selected' : '' }}>
        DS 350
    </option>

    <option value="DS_450"
        {{ request('bag_type') == 'DS_450' ? 'selected' : '' }}>
        DS 450
    </option>

    <option value="TBS_350"
        {{ request('bag_type') == 'TBS_350' ? 'selected' : '' }}>
        TBS 350
    </option>

    <option value="TBS_450"
        {{ request('bag_type') == 'TBS_450' ? 'selected' : '' }}>
        TBS 450
    </option>

    <option value="QBS_350"
        {{ request('bag_type') == 'QBS_350' ? 'selected' : '' }}>
        QBS 350
    </option>

    <option value="QBS_450"
        {{ request('bag_type') == 'QBS_450' ? 'selected' : '' }}>
        QBS 450
    </option>
</select>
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

@if($reportType == 'tables_bill_receipt')
    @include('report-analytics.MIS-report.tables_bill_receipt')
@endif

@if($reportType == 'tables_bill_refund')
    @include('report-analytics.MIS-report.tables_bill_refund')
@endif

@if($reportType == 'tables_cash_voucher')
    @include('report-analytics.MIS-report.tables_cash_voucher')
@endif

@if($reportType == 'tables_mis_periodic_cash_report')
    @include('report-analytics.MIS-report.tables_mis_periodic_cash_report')
@endif



@if($reportType == 'tables_total_component_prepared')
    @include('report-analytics.MIS-report.tables_total_component_prepared')
@endif

@if($reportType == 'tables_total_bags_collected')
    @include('report-analytics.MIS-report.tables_total_bags_collected')
@endif

@if($reportType == 'tables_total_component_discard')
    @include('report-analytics.MIS-report.tables_total_component_discard')
@endif
{{-- @if($reportType == 'sbtc_report')
    @include('report-analytics.MIS-report.tables_sbtc_report')
@endif --}}

@if($reportType == 'eraktkosh_report')
    @include('report-analytics.MIS-report.tables_eraktkosh_report')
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

<script>
$(document).ready(function() {
    
    function toggleFields() {
        let reportType = $('select[name="report_type"]').val();

        // --- Bag Type Visible only for TOTAL BAGS COLLECTED ---
        if (reportType === "tables_total_bags_collected") {
            $("#bagTypeWrapper").show();
        } else {
            $("#bagTypeWrapper").hide();
            $("#bag_type").val("");
        }

        // --- Component Visible for PREPARED & DISCARDED ---
        if (
            reportType === "tables_total_component_prepared" ||
            reportType === "tables_total_component_discard"
        ) {
            $("#component").show();
        } else {
            $("#component").hide();
            $("#componentSerach").val("");
        }
    }

    toggleFields(); // Run on page load

    $('select[name="report_type"]').on("change", function() {
        toggleFields();
    });

});
</script>



</body>
