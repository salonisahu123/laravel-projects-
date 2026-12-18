<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorJourney extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'donor_journeys';

    // Mass assignable fields
    protected $fillable = [
        'donor_id',
        'validated_by',
        'method',
        'blood_group',
        'anti_a',
        'anti_b',
        'anti_ab',
        'anti_d1',
        'anti_d2',
        'anti_a1',
        'anti_h',
        'igg_m1',
        'igg_m2',
        'igg_m',
        'a_cell',
        'b_cell',
        'o_cell',
         'antibody_option',
        'antibody_1',
        'antibody_2',
        'antibody_3',
        'blood_group_date',
        'blood_group_time',
        'blood_group_remark',
        'component_type',
        'component_subtype',
        'component_bag_count',
        'ttd_processing',
        'ttd_validate',
        'blood_group_date',
        'blood_group_validate_date',
        'blood_group_validate_time',
        'component_processing_date',
        'component_processing_time',
        'ttd_processing_date',
        'ttd_processing_time',
        'ttd_validation_date',
        'ttd_validation_time',  'blood_group_test_by',
    'blood_group_validated_by',
    'ttd_test_by',
    'ttd_validated_by',
    'ttd_moved_by',
    'ttd_bm_validate_date',
    'ttd_bm_validate_time',
    'component_plt',
    'component_hb','created_at','updated_at'
        
    ];

    // Cast JSON fields to array automatically
    protected $casts = [
        'ttd_processing' => 'array',
        'ttd_validate' => 'array',
       
    ];
    
   
    
protected $appends = ['tti_report', 'formatted_tests'];

public function getTtiReportAttribute()
{
    $tests = [
        'HIV'    => ['result' => '-', 'method' => '-'],
        'HBSAG'  => ['result' => '-', 'method' => '-'],
        'HCV'    => ['result' => '-', 'method' => '-'],
        'VDRL'   => ['result' => '-', 'method' => '-'],
        'MP'     => ['result' => '-', 'method' => '-'],
    ];

    foreach ($this->ttdTests as $test) {
        $type = strtoupper($test->test_type);

        if (isset($tests[$type])) {
            $tests[$type] = [
                'result' => $test->test_result,
                'method' => $test->method,
            ];
        }
    }

    return [
        'date'       => $this->ttd_validation_date,
        'unit_no'    => $this->id, // or bag number column
        'tests'      => $tests,
        'tested_by'  => optional($this->ttdTestedBy)->name,
        'validated_by' => optional($this->ttdValidatedBy)->name,
    ];
}


public function getFormattedTestsAttribute()
{
    $tests = [];
    foreach ($this->ttdTests as $test) {
        $tests[strtoupper($test->test_type)] = $test;
    }
    return $tests;
}

    // Relationships (optional, for easier access)
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    // You can also add helper methods for TTD data
    public function getTtdProcessingAttribute($value)
    {
        return json_decode($value, true) ?: [];
    }

    public function getTtdValidateAttribute($value)
    {
        return json_decode($value, true) ?: [];
    }
    
    public function components()
    {
        return $this->hasMany(DonorJourneyComponent::class, 'donor_journey_id');
    }

    // Optional: directly get all child component data through parent
    public function componentsData()
    {
        return $this->hasManyThrough(
            DonorJourneyComponentsData::class,
            DonorJourneyComponent::class,
            'donor_journey_id', 
            'component_id',     
            'id',               
            'id'                
        );
    }

 public function ttdTests()
    {
        return $this->hasMany(DonorJourneyTtdTest::class, 'donor_journey_id');
    }
public function bloodGroupTestedBy()
{
    return $this->belongsTo(User::class, 'blood_group_test_by');
}

public function bloodGroupValidatedBy()
{
    return $this->belongsTo(User::class, 'blood_group_validated_by');
}

public function ttdTestedBy()
{
    return $this->belongsTo(User::class, 'ttd_test_by');
}

public function ttdValidatedBy()
{
    return $this->belongsTo(User::class, 'ttd_validated_by');
}

public function ttdMovedBy()
{
    return $this->belongsTo(User::class, 'ttd_moved_by');
}


}
