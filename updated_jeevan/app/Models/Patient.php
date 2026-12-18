<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    
    protected $casts = [
    'component' => 'array',
];

protected $fillable = [
    'blood_bank_name',
    'disease_patient_id',
    'user_id',
    'unique_no',
    'request_type',
    'mother_name',
    'prefix',
    'first_name','dr_name',
    'middle_name',
    'surname',
    'gender',
    'age',
    'discount',
    'donor_type',
    'referred_by',
    'age_unit',
    'hospital',
    'transfusion_indication',
    'mobile_number',
    'component_amount',
    'testing_amount',
    'total_amount',
    'payment_mode','coupon_code'
];


    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = ucfirst(strtolower($value));
    }

    public function setMiddleNameAttribute($value)
    {
        $this->attributes['middle_name'] = $value ? ucfirst(strtolower($value)) : null;
    }

    public function setSurnameAttribute($value)
    {
        $this->attributes['surname'] = ucfirst(strtolower($value));
    }

public function components()
{
    return $this->hasMany(PatientComponent::class);
}
public function journeys()
{
    return $this->hasMany(PatientJourney::class, 'patient_id');
}

public function bagSubComponents() {
    return $this->hasMany(BloodGroupBagSubComponent::class);
}

public function allocations() {
    return $this->hasMany(PatientBloodAllocation::class);
}



public function journeyAllocations() {
    return $this->hasMany(PatientJourneysAllocation::class);
}

public function refunds()
{
    return $this->hasMany(PatientRefund::class);
}

}
