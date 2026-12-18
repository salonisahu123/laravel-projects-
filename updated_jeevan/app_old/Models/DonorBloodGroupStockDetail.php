<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorBloodGroupStockDetail extends Model
{
    use HasFactory;

    protected $table = 'donor_blood_group_stock_details';

    protected $fillable = [
        'blood_stock_id',
        'donor_id',
        'donor_journey_id',
        'bagbarcode',
        'component_id',
        'component_data_id',
        'status','created_at','updated_at'
    ];

    /**
     * Relationships
     */

    // Relation to blood stock
    public function bloodStock()
    {
        return $this->belongsTo(DonorBloodStock::class, 'blood_stock_id');
    }

    // Relation to donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    // Relation to donor journey
    public function donorJourney()
    {
        return $this->belongsTo(DonorJourney::class, 'donor_journey_id');
    }

    // Relation to component
    public function component()
    {
        return $this->belongsTo(DonorJourneyComponent::class, 'component_id');
    }

    // Relation to component data
    public function componentData()
    {
        return $this->belongsTo(DonorJourneyComponentsData::class, 'component_data_id');
    }

    // Optional: relation to patient allocations (if used in your logic)
    public function patientAllocations()
    {
        return $this->hasMany(PatientJourneysAllocation::class, 'donor_blood_group_stock_details_id');
    }

    // Optional: relation to sub-components (split)
    public function subComponents()
    {
        return $this->hasMany(BloodGroupBagSubComponent::class, 'donor_blood_group_stock_details_id');
    }
}
