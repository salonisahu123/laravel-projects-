<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodGroupBagSubComponent extends Model
{
    use HasFactory;

    protected $table = 'blood_group_bag_sub_components';

    protected $fillable = [
        'patient_journey_id',
        'donor_blood_group_stock_details_id', // FK to donor_blood_group_stock_details
        'bagbarcode',
        'donor_id',                           // FK to donors table
        'donor_journey_id',                   // FK to donor_journeys table
        'component_id',                        // FK to donor_journey_components
        'component_data_id',                   // FK to donor_journey_components_datas
        'patient_id',                          // FK to patients
        'component_name',
        'volume',
        'status','bag_issue_no_unique'
    ];

    /**
     * Relationships
     */

    // Blood stock detail
    public function bloodStockDetail()
    {
        return $this->belongsTo(DonorBloodGroupStockDetail::class, 'donor_blood_group_stock_details_id');
    }

    // Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
      public function patientJourney()
    {
        return $this->belongsTo(PatientJourney::class, 'patient_journey_id');
    }

    // Donor journey
    public function donorJourney()
    {
        return $this->belongsTo(DonorJourney::class, 'donor_journey_id');
    }

    // Component
    public function component()
    {
        return $this->belongsTo(DonorJourneyComponent::class, 'component_id');
    }

    // Component data
    public function componentData()
    {
        return $this->belongsTo(DonorJourneyComponentsData::class, 'component_data_id');
    }

    // Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }
}
