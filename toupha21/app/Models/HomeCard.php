<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeCard extends Model
{
    protected $fillable = [
        'section',
        'title',
        'subtitle',
        'description',
        'badge',
        'price',
        'bulk_price',
        'image',
        'link',
        'button_text',
        'extra_data',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active cards ordered by sort_order.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    /**
     * Scope for a specific section.
     */
    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section)->active();
    }

    /**
     * Get accessible image URL.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('assets/hero_diaries_square.png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'assets/') || str_starts_with($this->image, 'uploads/')) {
            return asset($this->image);
        }

        return asset('uploads/cards/' . $this->image);
    }
}
