<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampChecklist extends Model
{
    use HasFactory;

    protected $table = 'camp_checklists';

    protected $fillable = [
        'user_id',
        'organiser_name',
        'camp_name',
        'blood_bank_name',
        'facility_1', 'facility_2', 'facility_3', 'facility_4',
        'facility_5', 'facility_6', 'facility_7', 'facility_8',
        'facility_9', 'facility_10', 'facility_11', 'facility_12',
        'facility_13', 'facility_14', 'facility_15', 'facility_16',
    ];

    // Optional: cast facilities as boolean for easy true/false handling
    protected $casts = [
        'facility_1' => 'boolean',
        'facility_2' => 'boolean',
        'facility_3' => 'boolean',
        'facility_4' => 'boolean',
        'facility_5' => 'boolean',
        'facility_6' => 'boolean',
        'facility_7' => 'boolean',
        'facility_8' => 'boolean',
        'facility_9' => 'boolean',
        'facility_10' => 'boolean',
        'facility_11' => 'boolean',
        'facility_12' => 'boolean',
        'facility_13' => 'boolean',
        'facility_14' => 'boolean',
        'facility_15' => 'boolean',
        'facility_16' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
