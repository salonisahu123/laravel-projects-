<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'blood_bank_name',
        'Prefix',
        'authorize_person',
        'mobile',
        'email',
        'licence_no',
        'licence_expiry',
        'role_id',
        'logo',
        'address',
        'password',
        'password_word',
        'is_admin',
        'medical_officer_incharge',
        'patient_id_prefix',
        'donor_id_prefix',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* =========================
     | ROLE & PERMISSION
     ========================= */
    public function permission()
    {
        return $this->hasOne(Permission::class, 'role_id', 'role_id');
    }

   public function role()
{
    return $this->belongsTo(Role::class, 'role_id', 'id');
}

    /* =========================
     | DONOR RELATED
     ========================= */
    public function donors()
    {
        return $this->hasMany(Donor::class, 'user_id');
    }

    public function donorJourneysValidated()
    {
        return $this->hasMany(DonorJourney::class, 'validated_by');
    }

    public function bloodGroupTestedJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'blood_group_test_by');
    }

    public function bloodGroupValidatedJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'blood_group_validated_by');
    }

    public function ttdTestedJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'ttd_test_by');
    }

    public function ttdValidatedJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'ttd_validated_by');
    }

    public function ttdMovedJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'ttd_moved_by');
    }

    public function validatedTtdTests()
    {
        return $this->hasMany(DonorJourneyTtdTest::class, 'validated_by');
    }

    /* =========================
     | PATIENT RELATED
     ========================= */
    public function patients()
    {
        return $this->hasMany(Patient::class, 'user_id');
    }

    public function patientJourneysValidated()
    {
        return $this->hasMany(PatientJourney::class, 'validated_by');
    }

    public function patientJourneysAllocated()
    {
        return $this->hasMany(PatientJourney::class, 'allocated_by');
    }

    public function patientJourneysIssued()
    {
        return $this->hasMany(PatientJourney::class, 'issued_by');
    }

    public function patientJourneysBloodIssued()
    {
        return $this->hasMany(PatientJourney::class, 'bl_by');
    }

    public function patientJourneysCrossMatched()
    {
        return $this->hasMany(PatientJourney::class, 'cm_by');
    }
    public function qcReports()
{
    return $this->hasMany(QcReport::class, 'user_id');
}

}


