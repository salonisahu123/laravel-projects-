<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorJourneyComponentsData extends Model
{
    use HasFactory;

    protected $table = 'donor_journey_components_datas';

    protected $fillable = [
        'donor_journey_id',
        'donor_id',
        'bagbarcode',
        'collection_date',
        'collection_time',
        'gender',
        'component',
        'segment_tube_no',
        'result',
        'mb_vol','component_id','expired_date',  'validated_by',
                     'validated_date',
                       'validated_time', 
                       'valid_or_invalid' ,
                        'stock_wait', 
                        'available_vol' ,'created_at','updated_at'
    ];

    /**
     * Relationships
     */

    // Belongs to DonorJourney
public function donorJourney()
{
    return $this->belongsTo(DonorJourney::class, 'donor_journey_id');
}

// Convenience accessor for blood group
public function getBloodGroupAttribute()
{
    return $this->donorJourney->blood_group ?? null; // replace 'blood_group' with your actual column
}


    // Belongs to Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }
    
    public function parentComponent()
    {
        return $this->belongsTo(DonorJourneyComponent::class, 'component_id');
    }
    
    public function ttdTests()
{
    return $this->hasMany(DonorJourneyTtdTest::class, 'donor_journey_data_id');
}
public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
    public function bloodGroupStock()
{
    return $this->belongsTo(DonorBloodStock::class, 'blood_group'); // assuming blood_group column exists
}
public function patientAllocations()
{
    return $this->hasMany(PatientJourneysAllocation::class, 'component_data_id');
}

public function discardRegister()
{
    return $this->hasOne(ComponentDiscardRegister::class, 'component_data_id');
}
}
