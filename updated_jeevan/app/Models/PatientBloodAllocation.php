<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientBloodAllocation extends Model
{
    use HasFactory;

    protected $table = 'patient_blood_allocations';

    protected $fillable = [
        'donor_blood_group_stock_details_id', // FK to donor_blood_group_stock_details
        'patient_id',                         // FK to patients
        'component_data_id',                   // FK to donor_journey_components_datas
        'bagbarcode',
        'component',
        'component_mb_vol',
        'sub_vol',
        'sub_component_name',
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

    // Component data
    public function componentData()
    {
        return $this->belongsTo(DonorJourneyComponentsData::class, 'component_data_id');
    }
}
