<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComponentDiscardRegister extends Model
{
    use HasFactory;

    protected $table = 'component_discard_registers';

    protected $fillable = [
        'user_id',
        'blood_bank_name',
        'discard_no',
        'discard_type',
        'component_name',
        'reason',
        'remark',
        'bagbarcode',
        'donor_id',
        'component_id',
        'component_data_id',
        'validated_by',
        'auto_clave_start','auto_clave_end',
        'waste_discharging_incharge',
        'handed_over_to_mpcc_by',
        'collection_date',
    ];

    /* ================= RELATIONSHIPS ================= */

    // User who created the discard entry (Blood Bank User)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    // Parent Component (PRBC / Plasma / Platelet)
    public function component()
    {
        return $this->belongsTo(
            DonorJourneyComponent::class,
            'component_id'
        );
    }

    // Component Data (DonorJourneyComponentsData)
    public function componentData()
    {
        return $this->belongsTo(
            DonorJourneyComponentsData::class,
            'component_data_id'
        );
    }

    // Validated By (MO / Supervisor)
    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
    public function wasteDischargingIncharge()
    {
        return $this->belongsTo(User::class, 'waste_discharging_incharge');
    }
}
