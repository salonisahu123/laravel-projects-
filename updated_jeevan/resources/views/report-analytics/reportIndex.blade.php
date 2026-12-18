<style>
  .hidden {
    display: none;
  }
  /* Active link (already you have) */
#sidebarnav .sidebar-link.active,
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

/* Hover effect */
#sidebarnav .sidebar-link:hover {
    border-left: 3px solid #e7211c;   /* Left border red */
    color: #e7211c !important;        /* Text color red (optional) */
}

/**/
/* ===============================
   CARD CONTAINER
================================ */
.card-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  max-width: 100%;
  width: 100%;
  padding: 20px 30px;
}

/* ===============================
   CARD
================================ */
.card {
  border-radius: 16px;
  padding: 20px;
  background: #f9fafb;
  text-align: center;
  transition: 0.3s;
  display: flex;
  flex-direction: column;
  justify-content: center;
  height: 130px;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* ===============================
   CARD HEADER
================================ */
.card-header {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 20px;
  background: none !important;
  padding: 0px 15px !important;
  border-bottom: none !important;
  height: 100%;
  width: 100%;
}

/* ===============================
   ICON
================================ */
.card-header i, .card-header svg {
  width: 70px;
  height: 70px;
  font-size: 60px;
  line-height: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0;
  flex-shrink: 0;
}

/* ===============================
   TITLE
================================ */
.card h3 {
  font-size: 24px;
  font-weight: 700;
  margin: 0;
  text-align: left;
  text-transform: uppercase;
  line-height: 1.2;
  flex: 1;
}

/* ===============================
   RESPONSIVE
================================ */
@media (max-width: 1200px) {
  .card h3 {
    font-size: 20px;
  }
}

@media (max-width: 992px) {
  .card-header i, .card-header svg {
    width: 60px;
    height: 60px;
    font-size: 50px;
  }

  .card h3 {
    font-size: 18px;
  }
}

@media (max-width: 576px) {
  .card-header i, .card-header svg {
    width: 50px;
    height: 50px;
    font-size: 40px;
  }

  .card h3 {
    font-size: 16px;
  }
}

/**/

/* Individual card bg and icon colors */
.billing { background: #e8f5e9 !important; }
.billing i, .billing h3 { color: #0f172a; }

.mis { background: #e0f2ff !important; }
.mis i, .mis h3 { color: #0f172a; }

.issue { background: #fff4ed !important; }
.issue i, .issue h3 { color: #f97316; }

.stock { background: #f0faff !important; }
.stock i, .stock h3 { color: #0f172a; }

.voucher { background: #fff3e0 !important; }
.voucher i, .voucher h3 { color: #0f172a; }

.blood { background: #fff0f3 !important; }
.blood i, .blood h3 { color: #ef4444; }

.blood-du { background: #f9fafb !important; }
.blood-du i, .blood-du h3 { color: #0f172a; }

.donor { background: #fff0f3 !important; }
.donor i, .donor h3 { color: #ef4444; }

.eligible { background: #f0faff !important; }
.eligible i, .eligible h3 { color: #0e7490; }

.disease { background: #f3e8ff !important; }
.disease i, .disease h3 { color: #0f172a; }

.comp-donor { background: linear-gradient(135deg,#ffe4e6,#fff1f2) !important; }
.comp-donor i, .comp-donor h3 { color: #dc2626; }

.comp-patient { background: linear-gradient(135deg,#e0f2fe,#f0f9ff) !important; }
.comp-patient i, .comp-patient h3 { color: #2563eb; }

.legal { background: linear-gradient(135deg,#ede9fe,#f5f3ff) !important; }
.legal i, .legal h3 { color: #6d28d9; }

.discard { background: linear-gradient(135deg,#fee2e2,#fff7ed) !important; }
.discard h3 { color: #7f1d1d; }



    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

@php
    use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
<body>

    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <x-header />
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <x-sidebar />
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
   
            <div class="card-container">
                <!-- Patient Report -->
                @if(
                    PermissionHelper::check('patient_report_view_own') ||
                    PermissionHelper::check('patient_report_view_bank') ||
                    PermissionHelper::check('patient_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('patientReportFilter', ['company' => $company])}}">
                        <div class="card billing">
                            <div class="card-header">
                                <i class="fas fa-bars"></i>
                                <h3>PATIENT REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif
                
                <!-- Donor Report -->
                @if(
                    PermissionHelper::check('donor_report_view_own') ||
                    PermissionHelper::check('donor_report_view_bank') ||
                    PermissionHelper::check('donor_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('donorReportIndex', ['company' => $company])}}">
                        <div class="card mis">
                            <div class="card-header">
                                <i class="fas fa-chart-line"></i>
                                <h3>DONOR REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Component Report -->
                @if(
                    PermissionHelper::check('component_report_view_own') ||
                    PermissionHelper::check('component_report_view_bank') ||
                    PermissionHelper::check('component_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('componentReportIndex', ['company' => $company])}}">
                        <div class="card issue">
                            <div class="card-header">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h3>COMPONENT REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- MIS Report -->
                @if(
                    PermissionHelper::check('mis_report_view_own') ||
                    PermissionHelper::check('mis_report_view_bank') ||
                    PermissionHelper::check('mis_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('MISReportIndex', ['company' => $company])}}">
                        <div class="card stock">
                            <div class="card-header">
                                <i class="fas fa-boxes"></i>
                                <h3>MIS REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Loan Report -->
                @if(
                    PermissionHelper::check('loan_report_view_own') ||
                    PermissionHelper::check('loan_report_view_bank') ||
                    PermissionHelper::check('loan_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('loanReportIndex', ['company' => $company])}}">
                        <div class="card voucher">
                            <div class="card-header">
                                <i class="fas fa-print"></i>
                                <h3>LOAN REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Counter Report -->
                @if(
                    PermissionHelper::check('counter_report_view_own') ||
                    PermissionHelper::check('counter_report_view_bank') ||
                    PermissionHelper::check('counter_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('counterReportFilter', ['company' => $company])}}">
                        <div class="card blood">
                            <div class="card-header">
                                <i class="fas fa-tint"></i>
                                <h3>COUNTER REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif
                
                <!-- TTI Report -->
                @if(
                    PermissionHelper::check('tti_report_view_own') ||
                    PermissionHelper::check('tti_report_view_bank') ||
                    PermissionHelper::check('tti_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('ttiReportFilter', ['company' => $company])}}">
                        <div class="card blood-du">
                            <div class="card-header">
                                <i class="fas fa-vials"></i>
                                <h3>TTI REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- QC Report -->
                @if(
                    PermissionHelper::check('qc_report_view_own') ||
                    PermissionHelper::check('qc_report_view_bank') ||
                    PermissionHelper::check('qc_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{ route('legal.report.index', ['company' => $company]) }}#qcReportsSection">
                        <div class="card donor">
                            <div class="card-header">
                                <i class="fas fa-tint"></i>
                                <h3>QC REPORT</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Blood Bag History -->
                @if(
                    PermissionHelper::check('blood_bag_report_view_own') ||
                    PermissionHelper::check('blood_bag_report_view_bank') ||
                    PermissionHelper::check('blood_bag_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{ route('bloodBagHistoryIndex', ['company' => $company]) }}">
                        <div class="card eligible">
                            <div class="card-header">
                                <i class="fas fa-hand-holding-heart"></i>
                                <h3>BLOOD BAG HISTORY</h3>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Patient Disease Registration -->
                @if(
                    PermissionHelper::check('patient_disease_report_view_own') ||
                    PermissionHelper::check('patient_disease_report_view_bank') ||
                    PermissionHelper::check('patient_disease_report_view_all') ||
                    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
                )
                    <a href="{{route('patient-disease-registrations.index', ['company' => $company])}}">
                        <div class="card disease">
                            <div class="card-header">
                                <i class="fas fa-stethoscope"></i>
                                <h3>Patient Disease Registration</h3>
                            </div>
                        </div>
                    </a>
                @endif
                
                <!-- Completed Donor Journey -->
                <a href="{{route('donorSerology.CompletedDonorIndex', ['company' => $company])}}">
                    <div class="card comp-donor">
                        <div class="card-header">
                            <i class="fas fa-hand-holding-medical"></i>
                            <h3>COMPLETED DONOR JOURNEY</h3>
                        </div>
                    </div>
                </a>

                <!-- Completed Patient Journey -->
                <a href="{{route('completed.patientIndex', ['company' => $company])}}">
                    <div class="card comp-patient">
                        <div class="card-header">
                            <i class="fas fa-hospital-user"></i>
                            <h3>COMPLETED PATIENT JOURNEY</h3>
                        </div>
                    </div>
                </a>

                <!-- Legal Reports -->
                <a href="{{ route('legal.report.index', ['company' => $company]) }}">
                    <div class="card legal">
                        <div class="card-header">
                            <i class="fas fa-balance-scale"></i>
                            <h3>Legal Reports</h3>
                        </div>
                    </div>
                </a>

                <!-- Discard Register -->
                <a href="{{ route('component.discard.create', ['company' => $company]) }}" style="text-decoration:none;">
                    <div class="card discard">
                        <div class="card-header">
                            <!-- ===== ICON ===== -->
                            <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <!-- File -->
                                <rect x="16" y="14" width="26" height="34" rx="4" fill="#7f1d1d"/>
                                <rect x="19" y="18" width="20" height="26" rx="2" fill="#ffffff"/>
                                <!-- Lines -->
                                <line x1="22" y1="24" x2="36" y2="24" stroke="#9f1239" stroke-width="2"/>
                                <line x1="22" y1="30" x2="36" y2="30" stroke="#9f1239" stroke-width="2"/>
                                <line x1="22" y1="36" x2="32" y2="36" stroke="#9f1239" stroke-width="2"/>
                                <!-- Trash -->
                                <rect x="42" y="28" width="10" height="14" rx="2" fill="#dc2626"/>
                                <rect x="44" y="24" width="6" height="4" rx="1" fill="#b91c1c"/>
                                <line x1="45" y1="32" x2="45" y2="38" stroke="#fee2e2" stroke-width="2"/>
                                <line x1="49" y1="32" x2="49" y2="38" stroke="#fee2e2" stroke-width="2"/>
                            </svg>
                            <!-- ===== TITLE ===== -->
                            <h3>Discard Register</h3>
                        </div>
                    </div>
                </a>

            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <x-footer />
            <!-- ============================================================== -->
            <!-- End footer -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
    </div>
    <!-- ============================================================== -->
</body>
