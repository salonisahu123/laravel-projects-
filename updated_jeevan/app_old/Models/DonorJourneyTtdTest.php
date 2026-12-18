<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorJourneyTtdTest extends Model
{
    use HasFactory;

    protected $table = 'donor_journey_ttd_tests';

    protected $fillable = [
        'donor_journey_id',
        'donor_journey_data_id',
        'test_type',
        'method',
        'test_result','validated_by','validated_date','validated_time'  ,'created_at','updated_at'
    ];

     public function donorJourney()
    {
        return $this->belongsTo(DonorJourney::class, 'donor_journey_id');
    }

    // Belongs to donor journey data (component)
    public function donorJourneyData()
    {
        return $this->belongsTo(DonorJourneyComponentsData::class, 'donor_journey_data_id');
    }

    // User who validated the test
    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
