<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentApprovalType extends Model
{
    use HasFactory;

    protected $table = 'government_approval_types';

    protected $fillable = [
        'name',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Optional: relationship with approvals
     */
    public function approvals()
    {
        return $this->hasMany(GovernmentApproval::class, 'approval_type_id');
    }
}
