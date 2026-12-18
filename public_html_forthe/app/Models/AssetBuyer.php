<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetBuyer extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'requirement_type',
        'budget_range',
        'city',
        'state',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }
}