<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitPunchOption extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'is_mandatory',
        'mandatory_fields',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'mandatory_fields' => 'array',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
