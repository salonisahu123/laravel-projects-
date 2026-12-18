<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientComponentStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'patient_component_status_histories';

    protected $fillable = [
        'patient_id',
        'patient_component_id',
        'action_type',
        'old_status',
        'new_status',
        'remark',
        'action_by',
        'action_at','bag_bar_code'
    ];

    protected $casts = [
        'action_at' => 'datetime'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function patient()
    {
        return $this->belongsTo(Patient::class,'patient_id');
    }

    public function component()
    {
        return $this->belongsTo(PatientComponent::class,'patient_component_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'action_by');
    }
}