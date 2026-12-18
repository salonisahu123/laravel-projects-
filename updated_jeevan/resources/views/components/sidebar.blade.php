<style>
.sidebar-img-icon, .feather-icon {
    width: 23px;
    height: 23px;
    object-fit: contain;
    margin-right: 14px !important; /* text se thoda gap */
    vertical-align: middle;
    flex-shrink: 0;
}

/* Center icons perfectly when sidebar is collapsed */
#main-wrapper[data-sidebartype="mini-sidebar"] .sidebar-nav .sidebar-img-icon,
#main-wrapper[data-sidebartype="mini-sidebar"] .sidebar-nav .feather-icon {
    margin-right: 0 !important;
}



/* BASE STATE */
/* BASE STATE */
#sidebarnav .sidebar-link {
    background-color: transparent !important;
    color: #444 !important;
    border-radius: 0 30px 30px 0 !important; /* Flat left, round right */
    margin: 2px 15px 2px 0 !important; /* Right margin for spacing, no left margin */
    transition: all 0.2s ease !important;
    border-left: none !important;
}

/* ICON + TEXT DEFAULT */
#sidebarnav .sidebar-link i,
#sidebarnav .sidebar-link .hide-menu {
    color: #444 !important;
    transition: all 0.2s ease !important;
}

/* ACTIVE STATE */
#sidebarnav .sidebar-link.active {
    background-color: #e7211c !important;
    color: #fff !important;
    box-shadow: 0 4px 10px rgba(231, 33, 28, 0.25) !important;
}

/* ACTIVE ICON + TEXT */
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

/* HOVER (ONLY WHEN NOT ACTIVE) */
#sidebarnav .sidebar-link:not(.active):hover {
    background-color: rgba(231, 33, 28, 0.08) !important;
    color: #e7211c !important;
    transform: translateX(4px);
}

/* HOVER ICON + TEXT */
#sidebarnav .sidebar-link:not(.active):hover i,
#sidebarnav .sidebar-link:not(.active):hover .hide-menu {
    color: #e7211c !important;
}

/* ACTIVE SHOULD NOT CHANGE ON HOVER */
#sidebarnav .sidebar-link.active:hover {
    background-color: #e7211c !important;
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(231, 33, 28, 0.3) !important;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

@php
use App\Helpers\PermissionHelper;


    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
 $user = Auth::user();
@endphp
<aside class="left-sidebar" data-sidebarbg="skin6">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar" data-sidebarbg="skin6">
        <!-- Sidebar navigation-->
<nav class="sidebar-nav" style="padding-top: 0; margin-top: 0;">
    <ul id="sidebarnav">
        @if(PermissionHelper::check('dashboard_view_own') ||
    PermissionHelper::check('dashboard_view_bank') ||
    PermissionHelper::check('dashboard_view_all') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
<li class="sidebar-item">
    <a class="sidebar-link {{ Request::is($company.'/dashboard') ? 'active' : '' }}"
       href="{{ url($company.'/dashboard') }}">
        <i data-feather="home" class="feather-icon"></i>
        <span class="hide-menu">Dashboard</span>
    </a>
</li>
@endif

        <li class="list-divider"></li>
  @if(PermissionHelper::check('patient_view_own') ||
    PermissionHelper::check('patient_view_bank') ||
    PermissionHelper::check('patient_view_all')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
   <li class="sidebar-item">
<a class="sidebar-link {{ Request::is($company.'/patient*') ? 'active' : '' }}" 
   href="{{ route('patient.index', ['company' => $company]) }}">

    <img src="{{ asset('assets/images/06-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">

    <span class="hide-menu">Patient Registration</span>
</a>

</li>


@endif

@if(PermissionHelper::check('donor_view_own') ||
    PermissionHelper::check('donor_view_bank') ||
    PermissionHelper::check('donor_view_all')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')

        <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/donor*') ? 'active' : '' }}" 
               href="{{ route('donor.index', ['company' => $company]) }}">
              <img src="{{ asset('assets/images/06-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Donor Registration</span>
            </a>
        </li>
        
        @endif
        
 @if(PermissionHelper::check('patient_journey_view_own') ||
     PermissionHelper::check('patient_journey_view_bank') ||
     PermissionHelper::check('patient_journey_view_all') ||
     PermissionHelper::check('donor_journey_view_own') ||
     PermissionHelper::check('donor_journey_view_bank') ||
     PermissionHelper::check('donor_journey_view_all')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')

        <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/testing-serology*') ? 'active' : '' }}" 
               href="{{ route('serology.indexView', ['company' => $company]) }}">
                        <img src="{{ asset('assets/images/04-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Testing & Serology</span>
            </a>
        </li>
        @endif
        
        
 @if(PermissionHelper::check('blood_stock_view_own') ||
     PermissionHelper::check('blood_stock_view_bank') ||
     PermissionHelper::check('blood_stock_view_all') ||
     PermissionHelper::check('consumbles_stock_view_own') ||
     PermissionHelper::check('consumbles_stock_view_bank') ||
     PermissionHelper::check('consumbles_stock_view_all')||
     PermissionHelper::check('issue_consumbles_stock_view_own') ||
     PermissionHelper::check('issue_consumbles_stock_view_bank') ||
     PermissionHelper::check('issue_consumbles_stock_view_all')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')

        <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/inventory*') ? 'active' : '' }}" 
               href="{{ route('inventory.mainIndex', ['company' => $company]) }}">
                                  <img src="{{ asset('assets/images/03-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Inventory & Stock</span>
            </a>
        </li>
    @endif
    
    @php
$loanPermissions = [
    'loan_master_view_own','loan_master_view_bank','loan_master_view_all',
    'loan_master_add','loan_master_edit','loan_master_delete',

    'allocate_fraction_view_own','allocate_fraction_view_bank','allocate_fraction_view_all',
    'allocate_fraction_add','allocate_fraction_edit','allocate_fraction_delete',

    'send_fraction_view_own','send_fraction_view_bank','send_fraction_view_all',
    'send_fraction_add','send_fraction_edit','send_fraction_delete',

    'received_outward_view_own','received_outward_view_bank','received_outward_view_all',
    'received_outward_add','received_outward_delete',

    'loan_outward_view_own','loan_outward_view_bank','loan_outward_view_all',
    'loan_outward_add','loan_outward_edit','loan_outward_delete',
];

$canSeeLoanMenu = false;
foreach ($loanPermissions as $perm) {
    if (PermissionHelper::check($perm)) {
        $canSeeLoanMenu = true;
        break;
    }
}
@endphp

@if($canSeeLoanMenu ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
  <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/loan*') ? 'active' : '' }}" 
               href="{{ route('loan.loanIndexView', ['company' => $company]) }}">
                           <img src="{{ asset('assets/images/05-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Loan Request</span>
            </a>
        </li>
@endif

    
  @php
$campPermissions = [
    // Camp Registration
    'camp_registration_view_own','camp_registration_view_bank','camp_registration_view_all',
    'camp_registration_add','camp_registration_edit','camp_registration_delete',

    // Camp Checklist
    'camp_checklist_view_own','camp_checklist_view_bank','camp_checklist_view_all',
    'camp_checklist_add','camp_checklist_edit','camp_checklist_delete',

    // Camp Duty
    'camp_duty_view_own','camp_duty_view_bank','camp_duty_view_all',
    'camp_duty_add','camp_duty_edit','camp_duty_delete',
];

$canSeeCamp = false;

foreach ($campPermissions as $perm) {
    if (PermissionHelper::check($perm)) {
        $canSeeCamp = true;
        break;
    }
}
@endphp

@if($canSeeCamp ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
 <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/camp-management*') ? 'active' : '' }}" 
               href="{{ route('camp.management', ['company' => $company]) }}">
                <!--<i data-feather="calendar" class="feather-icon"></i>-->
                               <img src="{{ asset('assets/images/Screenshot__276_-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Camp Management</span>
            </a>
        </li>
@endif
    
@php
$reportPermissions = [

    // Patient Reports
    'patient_report_view_own','patient_report_view_bank','patient_report_view_all',

    // Donor Reports
    'donor_report_view_own','donor_report_view_bank','donor_report_view_all',

    // Component Reports
    'component_report_view_own','component_report_view_bank','component_report_view_all',

    // MIS Reports
    'mis_report_view_own','mis_report_view_bank','mis_report_view_all',

    // Loan Reports
    'loan_report_view_own','loan_report_view_bank','loan_report_view_all',

    // Counter Reports
    'counter_report_view_own','counter_report_view_bank','counter_report_view_all',

    // TTI Reports
    'tti_report_view_own','tti_report_view_bank','tti_report_view_all',

    // QC Reports
    'qc_report_view_own','qc_report_view_bank','qc_report_view_all',

    // Blood Bag Reports
    'blood_bag_report_view_own','blood_bag_report_view_bank','blood_bag_report_view_all',

    // Patient Disease Reports
    'patient_disease_report_view_own','patient_disease_report_view_bank','patient_disease_report_view_all',
];

$canSeeReports = false;

foreach ($reportPermissions as $perm) {
    if (PermissionHelper::check($perm)) {
        $canSeeReports = true;
        break;
    }
}
@endphp

@if($canSeeReports ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
 <li class="sidebar-item">
            <a class="sidebar-link {{ Request::is($company.'/report*') ? 'active' : '' }}" 
               href="{{ route('reportIndex', ['company' => $company]) }}">
                <!--<i data-feather="bar-chart-2" class="feather-icon"></i>-->
                                        <img src="{{ asset('assets/images/Screenshot__277_-removebg-preview.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
                <span class="hide-menu">Report & Analytics</span>
            </a>
        </li>
@endif

       

       

       @php
$adminPermissions = [

    // Blood Bank Master
    'blood_bank_m_view_own','blood_bank_m_view_bank','blood_bank_m_view_all',
    'blood_bank_m_add','blood_bank_m_edit','blood_bank_m_delete',

    // Blood Bank Staff
    'blood_bank_staff_view_own','blood_bank_staff_view_bank','blood_bank_staff_view_all',
    'blood_bank_staff_add','blood_bank_staff_edit','blood_bank_staff_delete',

    // Role Permission
    'role_permission_view_own','role_permission_view_bank','role_permission_view_all',
    'role_permission_add','role_permission_edit','role_permission_delete',

    // Banner
    'banner_view_own','banner_view_bank','banner_view_all',
    'banner_add','banner_edit','banner_delete',

    // Component
    'component_view_own','component_view_bank','component_view_all',
    'component_add','component_edit','component_delete',

    // Audit
    'audit_view_own','audit_view_bank','audit_view_all',
];

$canSeeAdmin = false;

foreach ($adminPermissions as $perm) {
    if (PermissionHelper::check($perm)) {
        $canSeeAdmin = true;
        break;
    }
}
@endphp

@if($canSeeAdmin ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
<li class="sidebar-item">
    <a class="sidebar-link {{ Request::is($company.'/admin*') ? 'active' : '' }}" 
       href="{{ route('admin.index', ['company' => $company]) }}">
        <!--<i data-feather="settings" class="feather-icon"></i>-->
                    <img src="{{ asset('assets/images/settingicon.png') }}" 
         class="sidebar-img-icon" 
         alt="Patient">
        <span class="hide-menu">Settings & Admin</span>
    </a>
</li>
@endif

    </ul>
</nav>

        
        
        
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
