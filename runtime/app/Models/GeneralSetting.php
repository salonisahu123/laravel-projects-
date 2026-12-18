<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class GeneralSetting extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'bank_name',
        'bank_branch',
        'bank_ifsc',
        'bank_account_no',
        'corporate_id',
        'pan',
        'tan',
        'gstin',
        'esi_registration',
        'pf_registration',
        'shop_act_registration',
        'labour_act_registration',
        'default_probation_period',
        'default_notice_period',
        'auto_confirm',
        'notify_employee',
        'notify_manager',
        'confirmation_letter_template',
        'additional_info_fields'
    ];

    protected $casts = [
        'additional_info_fields' => 'array',
        'auto_confirm' => 'boolean',
        'notify_employee' => 'boolean',
        'notify_manager' => 'boolean',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
