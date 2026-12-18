<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'department',
        'department_label',
        'category',
        'hero_icon',
        'tagline',
        'logo_path',
        'emblem_footer',
        'overview_badge',
        'overview',
        'focus_badge',
        'focus_title',
        'focus_areas',
        'activities_badge',
        'activities_title',
        'activities_description',
        'activities',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'focus_areas' => 'array',
        'activities' => 'array',
        'is_active' => 'boolean',
    ];
}
