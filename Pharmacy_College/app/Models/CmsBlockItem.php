<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsBlockItem extends Model
{
    public const SECTIONS = [
        'why_choose' => [
            'label' => 'Why Choose Us',
            'tab' => 'why_choose',
            'icon' => 'fa-solid fa-star',
            'default_item_icon' => 'fa-solid fa-circle-check',
        ],
        'approval' => [
            'label' => 'Approvals & Affiliations',
            'tab' => 'approval',
            'icon' => 'fa-solid fa-certificate',
            'default_item_icon' => 'fa-solid fa-shield-halved',
        ],
        'research_item' => [
            'label' => 'Research & Innovation',
            'tab' => 'research_item',
            'icon' => 'fa-solid fa-microscope',
            'default_item_icon' => 'fa-solid fa-flask',
        ],
        'campus_life' => [
            'label' => 'Campus Life & Student Facilities',
            'tab' => 'campus_life',
            'icon' => 'fa-solid fa-people-group',
            'default_item_icon' => 'fa-solid fa-star',
        ],
        'achievement' => [
            'label' => 'Achievements & Awards',
            'tab' => 'achievement',
            'icon' => 'fa-solid fa-trophy',
            'default_item_icon' => 'fa-solid fa-award',
        ],
        'gallery' => [
            'label' => 'Our Gallery',
            'tab' => 'gallery',
            'icon' => 'fa-solid fa-photo-film',
            'default_item_icon' => 'fa-solid fa-camera',
        ],
        'life_gallery' => [
            'label' => 'Life at SRGI',
            'tab' => 'life_gallery',
            'icon' => 'fa-solid fa-camera-retro',
            'default_item_icon' => 'fa-solid fa-image',
        ],
    ];

    protected $fillable = [
        'section',
        'group_key',
        'group_label',
        'badge',
        'title',
        'description',
        'icon',
        'image_url',
        'color_variant',
        'action_label',
        'action_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
