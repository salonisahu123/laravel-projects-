<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorJourneyComponent extends Model
{
    use HasFactory;

    protected $table = 'donor_journey_components';

    protected $fillable = [
        'donor_journey_id',
        'donor_id',
        'component_type',
        'component_subtype',
        'bag_count',
        'component_max_process_hrs',
        'component_bag_type',
        'component_machine','component_date','component_time','component_technician','status' ,'created_at','updated_at'
    ];

    // Relationships
    public function donorJourney()
    {
        return $this->belongsTo(DonorJourney::class, 'donor_journey_id');
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }
    public function children()
    {
        return $this->hasMany(DonorJourneyComponentsData::class, 'component_id');
    }
    

}
