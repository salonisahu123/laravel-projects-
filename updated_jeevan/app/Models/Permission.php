<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $fillable = [
        'role_id',
        'user_id',
        'company',

        // Dashboard
        'dashboard_view_own',
        'dashboard_view_bank',
        'dashboard_view_all',

        // Patient
        'patient_view_own',
        'patient_view_bank',
        'patient_view_all',
        'patient_add',
        'patient_edit',
        'patient_delete',
        'patient_print',

        // Donor
        'donor_view_own',
        'donor_view_bank',
        'donor_view_all',
        'donor_add',
        'donor_edit',
        'donor_delete',
        'donor_print',

        // Patient Journey
        'patient_journey_view_own',
        'patient_journey_view_bank',
        'patient_journey_view_all',
        'patient_journey_print_issue_report',
        'patient_journey_print_issue_stiker',
        'patient_journey_print_cm_stiker',

        // Donor Journey
        'donor_journey_view_own',
        'donor_journey_view_bank',
        'donor_journey_view_all',

        // Blood Stock
        'blood_stock_view_own',
        'blood_stock_view_bank',
        'blood_stock_view_all',

        // Consumables Stock
        'consumbles_stock_view_own',
        'consumbles_stock_view_bank',
        'consumbles_stock_view_all',
        'consumbles_stock_add',
        'consumbles_stock_edit',
        'consumbles_stock_delete',

        // Issue Consumables Stock
        'issue_consumbles_stock_view_own',
        'issue_consumbles_stock_view_bank',
        'issue_consumbles_stock_view_all',
        'issue_consumbles_stock_add',

        // Loan Master
        'loan_master_view_own',
        'loan_master_view_bank',
        'loan_master_view_all',
        'loan_master_add',
        'loan_master_edit',
        'loan_master_delete',

        // Allocate Fraction
        'allocate_fraction_view_own',
        'allocate_fraction_view_bank',
        'allocate_fraction_view_all',
        'allocate_fraction_add',
        'allocate_fraction_edit',
        'allocate_fraction_delete',

        // Send Fraction
        'send_fraction_view_own',
        'send_fraction_view_bank',
        'send_fraction_view_all',
        'send_fraction_add',
        'send_fraction_edit',
        'send_fraction_delete',

        // Received Outward
        'received_outward_view_own',
        'received_outward_view_bank',
        'received_outward_view_all',
        'received_outward_add',
        'received_outward_delete',

        // Loan Outward
        'loan_outward_view_own',
        'loan_outward_view_bank',
        'loan_outward_view_all',
        'loan_outward_add',
        'loan_outward_edit',
        'loan_outward_delete',

        // Camp Registration
        'camp_registration_view_own',
        'camp_registration_view_bank',
        'camp_registration_view_all',
        'camp_registration_add',
        'camp_registration_edit',
        'camp_registration_delete',

        // Camp Checklist
        'camp_checklist_view_own',
        'camp_checklist_view_bank',
        'camp_checklist_view_all',
        'camp_checklist_add',
        'camp_checklist_edit',
        'camp_checklist_delete',

        // Camp Duty
        'camp_duty_view_own',
        'camp_duty_view_bank',
        'camp_duty_view_all',
        'camp_duty_add',
        'camp_duty_edit',
        'camp_duty_delete',

        // Reports
        'patient_report_view_own',
        'patient_report_view_bank',
        'patient_report_view_all',

        'donor_report_view_own',
        'donor_report_view_bank',
        'donor_report_view_all',

        'component_report_view_own',
        'component_report_view_bank',
        'component_report_view_all',

        'mis_report_view_own',
        'mis_report_view_bank',
        'mis_report_view_all',

        'loan_report_view_own',
        'loan_report_view_bank',
        'loan_report_view_all',

        'counter_report_view_own',
        'counter_report_view_bank',
        'counter_report_view_all',

        'tti_report_view_own',
        'tti_report_view_bank',
        'tti_report_view_all',

        'qc_report_view_own',
        'qc_report_view_bank',
        'qc_report_view_all',

        'blood_bag_report_view_own',
        'blood_bag_report_view_bank',
        'blood_bag_report_view_all',

        'patient_disease_report_view_own',
        'patient_disease_report_view_bank',
        'patient_disease_report_view_all',

        // Blood Bank Master
        'blood_bank_m_view_own',
        'blood_bank_m_view_bank',
        'blood_bank_m_view_all',
        'blood_bank_m_add',
        'blood_bank_m_edit',
        'blood_bank_m_delete',

        // Blood Bank Staff
        'blood_bank_staff_view_own',
        'blood_bank_staff_view_bank',
        'blood_bank_staff_view_all',
        'blood_bank_staff_add',
        'blood_bank_staff_edit',
        'blood_bank_staff_delete',

        // Role Permission
        'role_permission_view_own',
        'role_permission_view_bank',
        'role_permission_view_all',
        'role_permission_add',
        'role_permission_edit',
        'role_permission_delete',

        // Banner
        'banner_view_own',
        'banner_view_bank',
        'banner_view_all',
        'banner_add',
        'banner_edit',
        'banner_delete',

        // Component
        'component_view_own',
        'component_view_bank',
        'component_view_all',
        'component_add',
        'component_edit',
        'component_delete',

        // Audit
        'audit_view_own',
        'audit_view_bank',
        'audit_view_all',
    ];

    protected $casts = [
        // All tinyint(1) cast to boolean
        'dashboard_view_own' => 'boolean',
        'dashboard_view_bank' => 'boolean',
        'dashboard_view_all' => 'boolean',

        // (You can add casts for all permissions if needed)
    ];

    // Relationship with Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

 
    
    public function has($permission)
{
    $user = auth()->user();
    if (!$user) return false;

    $isAdmin = strtolower($user->is_admin);
    $roleId  = strtolower($user->role_id);

    /**
     * ------------------------------------------
     * 1️⃣ SUPER ADMIN — ALL VIEW_ALL + ALL ACTIONS
     * ------------------------------------------
     */
    if ($isAdmin === 'admin') 
    {
        return (
            str_contains($permission, '_all') ||
            str_contains($permission, '_add') ||
            str_contains($permission, '_edit') ||
            str_contains($permission, '_delete') ||
            str_contains($permission, '_print')
        );
    }

    /**
     * ------------------------------------------
     * 2️⃣ BLOOD BANK ADMIN — VIEW_BANK + ACTIONS
     * ------------------------------------------
     */
    if ($isAdmin === 'blood_bank' && $roleId === 'admin') 
    {
        return (
            str_contains($permission, '_bank') ||
            str_contains($permission, '_add') ||
            str_contains($permission, '_edit') ||
            str_contains($permission, '_delete') ||
            str_contains($permission, '_print')
        );
    }

    /**
     * ------------------------------------------
     * 3️⃣ STAFF — IF NO ENTRY = NO ACCESS
     * ------------------------------------------
     */
    if ($isAdmin === 'staff') 
    {
        if (!$this->exists) {
            return false;
        }

        return !empty($this->$permission) && $this->$permission == 1;
    }

    /**
     * ------------------------------------------
     * 4️⃣ NORMAL USER — USE DATABASE VALUES
     * ------------------------------------------
     */
    return !empty($this->$permission) && $this->$permission == 1;
}


}
