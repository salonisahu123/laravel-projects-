<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffDocument extends Model
{
    protected $fillable = [
        'blood_bank_id',
        'user_id',
        'role_id',
        'document_type',
        'document_path',
        'created_by',
        'staff_name'
    ];
    
    public function user()
{
    return $this->belongsTo(User::class);
}



}

