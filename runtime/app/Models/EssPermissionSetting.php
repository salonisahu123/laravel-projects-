<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EssPermissionSetting extends Model
{
    use HasFactory;

    protected $table = 'ess_permission_settings';

    protected $fillable = [
        'business_id',
        'geo_tagging_enabled',
        'remote_punch_enabled',
        'remote_punch_location_only',
        'selfie_punch_enabled',
        'selfie_punch_location_only',
        'allow_viewing_salary_revisions',
    ];

    protected $casts = [
        'geo_tagging_enabled' => 'boolean',
        'remote_punch_enabled' => 'boolean',
        'remote_punch_location_only' => 'boolean',
        'selfie_punch_enabled' => 'boolean',
        'selfie_punch_location_only' => 'boolean',
        'allow_viewing_salary_revisions' => 'boolean',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
