<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetBuyInterest extends Model
{
    use HasFactory;

    protected $table = 'asset_buy_interests';

    protected $fillable = [
        'auth_id',
        'category_family',
        'specific_item',
        'condition',
        'project_type',
        'keys',
        'state_id',
        'district_id',
        'city',
        'budget',
        'timeline',
        'transport',
        'alert',
        'name',
        'mobile',
        'email',
        'review_status',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function getCategoryFamilyTitlesAttribute()
    {
        if (!$this->category_family) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->category_family)));
        if (empty($ids)) return 'N/A';
        $titles = LtbCategoryFamily::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->category_family;
    }

    public function getConditionTitlesAttribute()
    {
        if (!$this->condition) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->condition)));
        if (empty($ids)) return 'N/A';
        $titles = LtbCondition::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->condition;
    }
}
