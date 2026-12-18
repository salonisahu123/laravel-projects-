<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keychain extends Model
{
    protected $fillable = [
        'title',
        'category',
        'badge',
        'image',
        'price',
        'link',
        'description',
        'inquiry_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function categories(): array
    {
        return [
            'leather' => 'Premium Leather Keychains',
            'metal'   => 'Metal & Alloy Keychains',
            'acrylic' => 'Acrylic & Epoxy Keychains',
            'wooden'  => 'Wooden & Eco-friendly Keychains',
            'utility' => 'Multi-Utility Keychains',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('assets/Leather_Loop_Key Ring.png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'assets/') || str_starts_with($this->image, 'uploads/')) {
            return asset($this->image);
        }

        return asset('uploads/keychains/' . $this->image);
    }
}
