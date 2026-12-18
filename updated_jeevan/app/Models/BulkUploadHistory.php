<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkUploadHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blood_bank_name',
        'file_name',
        'file_path',
        'total_records',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
