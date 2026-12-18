<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentApproval extends Model
{
    protected $fillable = [
        'blood_bank_id',
        'approval_type_id',
        'license_number',
        'expiry_date',
        'document_path',
        'created_by'
    ];

    public function type()
    {
        return $this->belongsTo(GovernmentApprovalType::class, 'approval_type_id');
    }
}
