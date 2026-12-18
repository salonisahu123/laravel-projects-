<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewQcReport extends Model
{
    use HasFactory;

    protected $table = 'new_qc_reports';

    protected $fillable = [
        'report_name',
        'report_file',
        'expiry_date',
        'blood_group_name',
        'user_id',
    ];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
