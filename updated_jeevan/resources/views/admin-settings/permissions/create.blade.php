<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Permission</title>

    {{-- COMPACT DESIGN + MINI TOGGLE CSS --}}
   <style>
    .module-title {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
        padding-left: 4px;
        color:#364574;
    }

    .module-container {
        background: #fff;
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #dcdcdc;
        margin-bottom: 10px;
    }

    .permission-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
        border: 1px solid #e5e5e5;
        padding: 3px 6px;
        border-radius: 4px;
    }

    .permission-label {
        font-size: 11px;
        font-weight: 500;
        color: #333;
    }

    .toggle-switch {
        position: relative;
        width: 22px;
        height: 12px;
    }

    .toggle-switch input { display:none; }

    .toggle-slider {
        position:absolute;
        inset:0;
        background:#c7c7c7;
        border-radius:20px;
        transition:.2s;
    }

    .toggle-slider:before {
        content:"";
        position:absolute;
        width:10px;
        height:10px;
        top:1px;
        left:1px;
        background:white;
        border-radius:50%;
        transition:.2s;
    }

    .toggle-switch input:checked + .toggle-slider {
        background:#364574;
    }

    .toggle-switch input:checked + .toggle-slider:before {
        transform:translateX(10px);
    }

    .perm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 6px;
    }

    .role-select-box {
        background:#fff;
        padding:12px;
        border-radius:6px;
        border:1px solid #e5e5e5;
        margin-bottom:12px;
    }
</style>


    @php
        $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    @endphp

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>

<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed">

    {{-- HEADER --}}
    <x-header />

    {{-- SIDEBAR --}}
    <x-sidebar />

    {{-- PAGE WRAPPER --}}
    <div class="page-wrapper">

        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-body">

                            <h4 class="page-title">Add Permission</h4>

                            <form action="{{ route('permissions.store', $company) }}" method="POST">
                                @csrf
{{-- ROLE SELECT BOX --}}
<div class="role-select-box col-md-4">
    <label class="form-label fw-bold">Select Role</label>

    <select name="role_id" class="form-select form-select-sm" required>
        <option value="">-- Select Role --</option>

        @forelse($roles as $role)
            <option value="{{ $role->id }}">
                {{ $role->role_name }}
            </option>
        @empty
            <option value="" disabled>
                No roles available
            </option>
        @endforelse
    </select>
</div>


                                {{-- PERMISSIONS GROUPS --}}
                                   @php
                            $modules = [

                                "Dashboard" => [
                                    "dashboard_view_own" => "View Own",
                                    "dashboard_view_bank" => "View Bank",
                                    "dashboard_view_all" => "View All",
                                ],

                                "Patient" => [
                                    "patient_view_own" => "View Own",
                                    "patient_view_bank" => "View Bank",
                                    "patient_view_all" => "View All",
                                    "patient_add" => "Add",
                                    "patient_edit" => "Edit",
                                    "patient_delete" => "Delete",
                                    "patient_print" => "Print",
                                ],

                                "Donor" => [
                                    "donor_view_own" => "View Own",
                                    "donor_view_bank" => "View Bank",
                                    "donor_view_all" => "View All",
                                    "donor_add" => "Add",
                                    "donor_edit" => "Edit",
                                    "donor_delete" => "Delete",
                                    "donor_print" => "Print",
                                ],

                                "Patient Journey" => [
                                    "patient_journey_view_own" => "View Own",
                                    "patient_journey_view_bank" => "View Bank",
                                    "patient_journey_view_all" => "View All",
                                    "patient_journey_print_issue_report" => "Issue Report Print",
                                    "patient_journey_print_issue_stiker" => "Sticker Print",
                                    "patient_journey_print_cm_stiker" => "CM Sticker Print",
                                ],

                                "Donor Journey" => [
                                    "donor_journey_view_own" => "View Own",
                                    "donor_journey_view_bank" => "View Bank",
                                    "donor_journey_view_all" => "View All",
                                ],

                                "Blood Stock" => [
                                    "blood_stock_view_own" => "View Own",
                                    "blood_stock_view_bank" => "View Bank",
                                    "blood_stock_view_all" => "View All",
                                ],

                                "Consumables Stock" => [
                                    "consumbles_stock_view_own" => "View Own",
                                    "consumbles_stock_view_bank" => "View Bank",
                                    "consumbles_stock_view_all" => "View All",
                                    "consumbles_stock_add" => "Add",
                                    "consumbles_stock_edit" => "Edit",
                                    "consumbles_stock_delete" => "Delete",
                                ],

                                "Issue Consumables Stock" => [
                                    "issue_consumbles_stock_view_own" => "View Own",
                                    "issue_consumbles_stock_view_bank" => "View Bank",
                                    "issue_consumbles_stock_view_all" => "View All",
                                    "issue_consumbles_stock_add" => "Add",
                                ],

                                "Loan Master" => [
                                    "loan_master_view_own" => "View Own",
                                    "loan_master_view_bank" => "View Bank",
                                    "loan_master_view_all" => "View All",
                                    "loan_master_add" => "Add",
                                    "loan_master_edit" => "Edit",
                                    "loan_master_delete" => "Delete",
                                ],

                                "Allocate Fraction" => [
                                    "allocate_fraction_view_own" => "View Own",
                                    "allocate_fraction_view_bank" => "View Bank",
                                    "allocate_fraction_view_all" => "View All",
                                    "allocate_fraction_add" => "Add",
                                    "allocate_fraction_edit" => "Edit",
                                    "allocate_fraction_delete" => "Delete",
                                ],

                                "Send Fraction" => [
                                    "send_fraction_view_own" => "View Own",
                                    "send_fraction_view_bank" => "View Bank",
                                    "send_fraction_view_all" => "View All",
                                    "send_fraction_add" => "Add",
                                    "send_fraction_edit" => "Edit",
                                    "send_fraction_delete" => "Delete",
                                ],

                                "Received Outward" => [
                                    "received_outward_view_own" => "View Own",
                                    "received_outward_view_bank" => "View Bank",
                                    "received_outward_view_all" => "View All",
                                    "received_outward_add" => "Add",
                                    "received_outward_delete" => "Delete",
                                ],

                                "Loan Outward" => [
                                    "loan_outward_view_own" => "View Own",
                                    "loan_outward_view_bank" => "View Bank",
                                    "loan_outward_view_all" => "View All",
                                    "loan_outward_add" => "Add",
                                    "loan_outward_edit" => "Edit",
                                    "loan_outward_delete" => "Delete",
                                ],

                                "Camp Registration" => [
                                    "camp_registration_view_own" => "View Own",
                                    "camp_registration_view_bank" => "View Bank",
                                    "camp_registration_view_all" => "View All",
                                    "camp_registration_add" => "Add",
                                    "camp_registration_edit" => "Edit",
                                    "camp_registration_delete" => "Delete",
                                ],

                                "Camp Checklist" => [
                                    "camp_checklist_view_own" => "View Own",
                                    "camp_checklist_view_bank" => "View Bank",
                                    "camp_checklist_view_all" => "View All",
                                    "camp_checklist_add" => "Add",
                                    "camp_checklist_edit" => "Edit",
                                    "camp_checklist_delete" => "Delete",
                                ],

                                "Camp Duty" => [
                                    "camp_duty_view_own" => "View Own",
                                    "camp_duty_view_bank" => "View Bank",
                                    "camp_duty_view_all" => "View All",
                                    "camp_duty_add" => "Add",
                                    "camp_duty_edit" => "Edit",
                                    "camp_duty_delete" => "Delete",
                                ],

                                "Reports" => [
                                    "patient_report_view_own" => "Patient Report Own",
                                    "patient_report_view_bank" => "Patient Report Bank",
                                    "patient_report_view_all" => "Patient Report All",

                                    "donor_report_view_own" => "Donor Report Own",
                                    "donor_report_view_bank" => "Donor Report Bank",
                                    "donor_report_view_all" => "Donor Report All",

                                    "component_report_view_own" => "Component Report Own",
                                    "component_report_view_bank" => "Component Report Bank",
                                    "component_report_view_all" => "Component Report All",

                                    "mis_report_view_own" => "MIS Report Own",
                                    "mis_report_view_bank" => "MIS Report Bank",
                                    "mis_report_view_all" => "MIS Report All",

                                    "loan_report_view_own" => "Loan Report Own",
                                    "loan_report_view_bank" => "Loan Report Bank",
                                    "loan_report_view_all" => "Loan Report All",

                                    "counter_report_view_own" => "Counter Report Own",
                                    "counter_report_view_bank" => "Counter Report Bank",
                                    "counter_report_view_all" => "Counter Report All",

                                    "tti_report_view_own" => "TTI Report Own",
                                    "tti_report_view_bank" => "TTI Report Bank",
                                    "tti_report_view_all" => "TTI Report All",

                                    "qc_report_view_own" => "QC Report Own",
                                    "qc_report_view_bank" => "QC Report Bank",
                                    "qc_report_view_all" => "QC Report All",

                                    "blood_bag_report_view_own" => "Blood Bag Report Own",
                                    "blood_bag_report_view_bank" => "Blood Bag Report Bank",
                                    "blood_bag_report_view_all" => "Blood Bag Report All",

                                    "patient_disease_report_view_own" => "Disease Report Own",
                                    "patient_disease_report_view_bank" => "Disease Report Bank",
                                    "patient_disease_report_view_all" => "Disease Report All",
                                ],

                                "Blood Bank Master" => [
                                    "blood_bank_m_view_own" => "View Own",
                                    "blood_bank_m_view_bank" => "View Bank",
                                    "blood_bank_m_view_all" => "View All",
                                    "blood_bank_m_add" => "Add",
                                    "blood_bank_m_edit" => "Edit",
                                    "blood_bank_m_delete" => "Delete",
                                ],

                                "Blood Bank Staff" => [
                                    "blood_bank_staff_view_own" => "View Own",
                                    "blood_bank_staff_view_bank" => "View Bank",
                                    "blood_bank_staff_view_all" => "View All",
                                    "blood_bank_staff_add" => "Add",
                                    "blood_bank_staff_edit" => "Edit",
                                    "blood_bank_staff_delete" => "Delete",
                                ],

                                "Role Permission" => [
                                    "role_permission_view_own" => "View Own",
                                    "role_permission_view_bank" => "View Bank",
                                    "role_permission_view_all" => "View All",
                                    "role_permission_add" => "Add",
                                    "role_permission_edit" => "Edit",
                                    "role_permission_delete" => "Delete",
                                ],

                                "Banner" => [
                                    "banner_view_own" => "View Own",
                                    "banner_view_bank" => "View Bank",
                                    "banner_view_all" => "View All",
                                    "banner_add" => "Add",
                                    "banner_edit" => "Edit",
                                    "banner_delete" => "Delete",
                                ],

                                "Component" => [
                                    "component_view_own" => "View Own",
                                    "component_view_bank" => "View Bank",
                                    "component_view_all" => "View All",
                                    "component_add" => "Add",
                                    "component_edit" => "Edit",
                                    "component_delete" => "Delete",
                                ],

                                "Audit" => [
                                    "audit_view_own" => "View Own",
                                    "audit_view_bank" => "View Bank",
                                    "audit_view_all" => "View All",
                                ],

                            ];
                        @endphp


                      
@php
use App\Helpers\PermissionHelper;

$user = Auth::user();

$isSuperAdmin = strtolower($user->is_admin) === 'admin';
$isRoleAdmin  = strtolower($user->role_id) === 'admin';

$filteredModules = [];

foreach ($modules as $moduleName => $permissionsList) {

    // -------------------------------------------------
    // ❌ HIDE "Blood Bank Master" FOR ROLE ADMIN
    // -------------------------------------------------
    if ($isRoleAdmin && $moduleName === 'Blood Bank Master' || $isRoleAdmin && $moduleName ==='Banner') {
        continue; // completely skip this module
    }

    $allowedPermissions = [];

    foreach ($permissionsList as $permKey => $label) {

        // ----------------------------------
        // 1️⃣ SUPER ADMIN → SHOW EVERYTHING
        // ----------------------------------
        if ($isSuperAdmin) {
            $allowedPermissions[$permKey] = $label;
            continue;
        }

        // ----------------------------------
        // 2️⃣ ROLE ADMIN → HIDE *_view_all
        // ----------------------------------
        if ($isRoleAdmin) {
            if (str_ends_with($permKey, '_view_all')) {
                continue;
            }

            $allowedPermissions[$permKey] = $label;
            continue;
        }

        // ----------------------------------
        // 3️⃣ NORMAL STAFF → CHECK PERMISSION
        // ----------------------------------
        if (PermissionHelper::check($permKey)) {
            $allowedPermissions[$permKey] = $label;
        }
    }

    if (!empty($allowedPermissions)) {
        $filteredModules[$moduleName] = $allowedPermissions;
    }
}
@endphp




{{-- Now use filtered modules --}}
@foreach($filteredModules as $module => $items)

<div class="module-container">
    <div class="module-title">{{ $module }}</div>

    <div class="perm-grid">
        @foreach($items as $key => $label)

            @php
                $parts = explode('_', $key);
                $moduleParts = array_slice($parts, 0, max(1, count($parts) - 2));
                $moduleKey = implode('_', $moduleParts);
                $isView = strpos($key, '_view_') !== false;
            @endphp

            <div class="permission-box">
                <span class="permission-label">{{ $label }}</span>

                <label class="toggle-switch">
                    <input type="checkbox"
                           class="perm-toggle"
                           data-module="{{ $moduleKey }}"
                           data-type="{{ $isView ? 'view' : 'action' }}"
                           name="{{ $key }}"
                           value="1">
                    <span class="toggle-slider"></span>
                </label>
            </div>

        @endforeach
    </div>
</div>

@endforeach





                                {{-- SUBMIT BUTTON --}}
                                <div class="text-end mt-3">
                                    <a href="{{ route('permissions.index', $company) }}" 
                                       class="btn btn-secondary btn-sm">Back</a>

                                    <button class="btn btn-primary btn-sm">
                                        Save Permission
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <x-footer />
    </div>

</div>

</body>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".perm-toggle").forEach(function (checkbox) {

        checkbox.addEventListener("change", function () {
            const type = this.dataset.type;
            const module = this.dataset.module;

            if (type === 'view' && this.checked) {
                document.querySelectorAll(`.perm-toggle[data-module="${module}"][data-type="view"]`)
                    .forEach(function (other) {
                        if (other !== checkbox) other.checked = false;
                    });
            }

        });
    });

});
</script>



</html>
