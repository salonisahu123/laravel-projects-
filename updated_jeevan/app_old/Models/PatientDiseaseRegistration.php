<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientDiseaseRegistration extends Model
{
    use HasFactory;

    protected $table = 'patient_disease_registrations';

    protected $fillable = [
        'disease_name',
        'first_name',
        'middle_name',
        'age',
        'age_unit',
        'last_name',
        'hospital_name',
        'mobile',
        'date',
        'guardian_mobile_no',
        'guardian_first_name',
        'guardian_middle_name',
        'guardian_last_name',
        'address'
    ];
     public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = $this->capitalizeName($value);
    }

    public function setMiddleNameAttribute($value)
    {
        $this->attributes['middle_name'] = $this->capitalizeName($value);
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = $this->capitalizeName($value);
    }

    /**
     * Automatically format guardian names
     */
    public function setGuardianFirstNameAttribute($value)
    {
        $this->attributes['guardian_first_name'] = $this->capitalizeName($value);
    }

    public function setGuardianMiddleNameAttribute($value)
    {
        $this->attributes['guardian_middle_name'] = $this->capitalizeName($value);
    }

    public function setGuardianLastNameAttribute($value)
    {
        $this->attributes['guardian_last_name'] = $this->capitalizeName($value);
    }

    /**
     * Helper to clean and capitalize names
     */
    private function capitalizeName($value)
    {
        if (is_null($value)) {
            return null;
        }
        // remove unwanted characters (- , . etc)
        $cleaned = preg_replace('/[^A-Za-z\s]/', '', $value);

        // convert to lowercase then capitalize each word
        return ucwords(strtolower(trim($cleaned)));
    }
}
