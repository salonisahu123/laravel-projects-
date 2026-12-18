<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientJourneysAllocation extends Model
{
    use HasFactory;

    protected $table = 'patient_journeys_allocations';

    // Mass assignable attributes
    protected $fillable = [
        'patient_journey_id',
        'patient_id',
        'donor_blood_group_stock_details_id',
        'donor_id',
        'component_data_id',
        'component_name',
        'volume',
        'status',
        'bagbarcode',
        'component_type',
        'sub_component_id',
        'component',
        'sub_component_name',
        'sub_vol','bag_issue_no_unique', 
        
        // NEW WORKFLOW FIELDS
        'allocation_status',
        'allocation_step',
        'cross_match_test_by',
        'cross_match_test_at',
        'cross_match_validate_by',
        'cross_match_validate_at',
        'cross_match_issue_by',
        'cross_match_issue_at',

        'patient_cross_method',
        'patient_cross_component',
        'patient_cross_major_rt',
        'patient_cross_minor_rt',
         'patient_cross_compatibility',
         'bag_issue_by' ,
         'bag_issue_at',
         'bag_visual_inspection' ,'patient_component_id'
    ];

    /**
     * Relationships
     */

    // Patient journey
    public function patientJourney()
    {
        return $this->belongsTo(PatientJourney::class, 'patient_journey_id');
    }

    // Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    // Donor blood group stock
    public function bloodStock()
    {
        return $this->belongsTo(DonorBloodGroupStockDetail::class, 'donor_blood_group_stock_details_id');
    }

    // Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    // Component data
    public function componentData()
    {
        return $this->belongsTo(DonorJourneyComponentsData::class, 'component_data_id');
    }

    // Sub-component (optional)
    public function subComponent()
    {
        return $this->belongsTo(BloodGroupBagSubComponent::class, 'sub_component_id');
    }


    public function crossMatchTestBy()
    {
        return $this->belongsTo(User::class, 'cross_match_test_by');
    }

    public function crossMatchValidateBy()
    {
        return $this->belongsTo(User::class, 'cross_match_validate_by');
    }

    public function crossMatchIssueBy()
    {
        return $this->belongsTo(User::class, 'cross_match_issue_by');
    }
     public function issuedByUser()
    {
        return $this->belongsTo(User::class, 'bag_issue_by');
    }
}
