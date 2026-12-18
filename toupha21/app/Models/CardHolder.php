<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardHolder extends Model
{
    protected $fillable = [
        'title',
        'category',
        'badge',
        'image',
        'description',
        'specs',
        'retail_price',
        'bulk_price',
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
            'steel'  => 'Stainless Steel & Leather',
            'cutout' => 'Geometric Cutout Frames',
            'arched' => 'Arched Flap & Metallic Strip',
            'rfid'   => 'RFID Pop-Up & Slim Cases',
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

    public function getSpecsArrayAttribute(): array
    {
        if (empty($this->specs)) {
            return [];
        }

        if (is_array($this->specs)) {
            return $this->specs;
        }

        $decoded = json_decode($this->specs, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        return array_filter(array_map('trim', explode(',', $this->specs)));
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'steel'  => 'badge-wave',
            'cutout' => 'badge-cutout',
            'arched' => 'badge-gold',
            'rfid'   => 'badge-rfid',
            default  => 'badge-steel',
        };
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'assets/') || str_starts_with($this->image, 'uploads/')) {
            return asset($this->image);
        }

        return asset('uploads/card_holders/' . $this->image);
    }
}
