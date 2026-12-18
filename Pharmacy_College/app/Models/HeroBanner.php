<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    protected $fillable = [
        'subtitle', 'title', 'description', 'image_url', 'features',
        'primary_btn_label', 'primary_btn_url', 'secondary_btn_label',
        'secondary_btn_url', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
