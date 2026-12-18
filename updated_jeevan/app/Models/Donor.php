<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_type', 'prefix', 'first_name', 'middle_name', 'last_name','donor_id_proof',
        'dob', 'age', 'age_type', 'gender', 'address', 'mobile', 'last_donated',
        'profession', 'consent_sms', 'consent_call', 'donor_for', 'donor_approve',
        'counselling_by', 'donor_defer', 'user_id', 'blood_bank_name',
        'state', 'district', 'donor_id',

        // Medical
        'blood_group', 'weight', 'hb', 'technician_name', 'bp', 'pulse',
        'body_temp', 'height', 'arms_inspected', 'post_tips', 'medical_officer',
        'deferred_reason', 'apheresis_donor', 'vein_ok', 'pre_screening',

        // Bag
        'donation_date', 'donation_time', 'bag_type', 'manufacturer',
        'batch_number', 'segment', 'ml', 'unique_number', 'print_barcode',
        'step', 'status', 'camp_id', 'camp_excel_import_id', 'signature',
        'created_at','updated_at'
    ];

    /* ===========================
     | Name Mutators
     =========================== */

    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = $this->formatName($value);
    }

    public function setMiddleNameAttribute($value)
    {
        $this->attributes['middle_name'] = $value ? $this->formatName($value) : null;
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = $value ? $this->formatName($value) : null;
    }

    private function formatName($value)
    {
        return ucwords(strtolower(trim($value)));
    }

    /* ===========================
     | RELATIONSHIPS
     =========================== */

    // 1️⃣ Donor → Journeys
    public function donorJourneys()
    {
        return $this->hasMany(DonorJourney::class, 'donor_id', 'id');
    }

    // 2️⃣ Donor → Journey Component Data
    public function donorJourneyComponentDatas()
    {
        return $this->hasMany(DonorJourneyComponentsData::class, 'donor_id', 'id');
    }

    // 3️⃣ Donor → Blood Group Stock Details
    public function bloodGroupStockDetails()
    {
        return $this->hasMany(DonorBloodGroupStockDetail::class, 'donor_id', 'id');
    }

    // 4️⃣ Donor → Blood Bag Sub Components
    public function bloodBagSubComponents()
    {
        return $this->hasMany(BloodGroupBagSubComponent::class, 'donor_id', 'id');
    }

    // 5️⃣ Donor → Patient Journey Allocations
    public function patientJourneyAllocations()
    {
        return $this->hasMany(PatientJourneysAllocation::class, 'donor_id', 'id');
    }

    // 6️⃣ Donor → User (Blood Bank / Staff)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function camp()
{
    return $this->belongsTo(Camp::class, 'camp_id');
}
}
