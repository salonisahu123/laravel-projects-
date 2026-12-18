<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LtbKeysRange extends Model
{
    use HasFactory;

    protected $table = 'ltb_keys_ranges';

    protected $fillable = [
        'name',
        'title',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getTitleAttribute()
    {
        return $this->attributes['title'] ?? $this->attributes['name'] ?? '';
    }

    public function getNameAttribute()
    {
        return $this->attributes['name'] ?? $this->attributes['title'] ?? '';
    }
}
