<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcReport extends Model
{
    use HasFactory;

    protected $table = 'qc_reports';

    protected $fillable = [
        'user_id',
        'blood_bank_name',
        'cbc',
        'culture_report',
        'ffp_coagulation_factor',
    ];

    /* ================= RELATIONSHIPS ================= */

    // QC report belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
