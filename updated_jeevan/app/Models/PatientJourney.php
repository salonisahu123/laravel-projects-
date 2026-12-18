<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientJourney extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel naming conventions)
    protected $table = 'patient_journeys';


    // Mass assignable fields
    protected $fillable = [
        'patient_id',
        'method',
        'blood_group',
        'anti_a',
        'anti_b',
        'anti_ab',
        'anti_d1',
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
        'date',
        'time',
        'remark',
        'status',
        'validated_by',
        'validation_date',
        'validation_time',
        'bag_id',
        'allocated_by',
        'cross_method',
        'cross_component',
        'cross_major_rt',
        'cross_minor_rt',
        'cross_compatibility',
        'cross_validated_by',
        'cross_validation_date',
        'cross_validation_time',
        'bag_issue_patient',
        'issued_by',
        'bag_issue_number',
        'bag_issue_visual',
        'validated_by','cross_validated_by','issued_by','allocated_by',
        'bl_date','bl_time','bl_by','cm_date','cm_time','cm_by','bag_issue_date','bag_issue_time','mother_blood_group','report_unique_issue_no'
    ];

    // Dates to be cast automatically
  
public function allocations()
{
    return $this->hasMany(\App\Models\PatientJourneysAllocation::class, 'patient_journey_id');
}

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function validatedByUser()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function allocatedByUser()
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }

    public function crossValidatedByUser()
    {
        return $this->belongsTo(User::class, 'cross_validated_by');
    }

    public function issuedByUser()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
    public function bloodGroupBagSubComponents()
{
    return $this->hasMany(BloodGroupBagSubComponent::class, 'patient_journey_id');
}

}
