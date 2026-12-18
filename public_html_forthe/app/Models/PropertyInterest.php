<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyInterest extends Model
{
    use HasFactory;

    protected $table = 'property_interests';

    protected $fillable = [
        'auth_id',
        'name',
        'company_name',
        'role_type',
        'mobile',
        'email',
        'city',
        'state_id',
        'looking_for',
        'opportunity_cluster',
        'preferred_state_id',
        'preferred_district_id',
        'hotel_type',
        'keys_range',
        'deal_model_interest',
        'budget_range',
        'hospitality_experience',
        'hotels_owned',
        'timeline',
        'funding_status',
        'nda_willingness',
        'advisor_support',
        'seriousness_level',
        'notes',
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

    public function preferredState()
    {
        return $this->belongsTo(State::class, 'preferred_state_id');
    }

    public function preferredDistrict()
    {
        return $this->belongsTo(District::class, 'preferred_district_id');
    }

    // Accessors to resolve master titles from stored IDs or fallback string

    public function getRoleTypeNameAttribute()
    {
        if (!$this->role_type) return 'N/A';
        if (is_numeric($this->role_type)) {
            return RiRoleType::where('id', $this->role_type)->value('title') ?? $this->role_type;
        }
        return $this->role_type;
    }

    public function getLookingForTitlesAttribute()
    {
        if (!$this->looking_for) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->looking_for)));
        if (empty($ids)) return 'N/A';
        $titles = RiLookingFor::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->looking_for;
    }

    public function getOpportunityClusterTitlesAttribute()
    {
        if (!$this->opportunity_cluster) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->opportunity_cluster)));
        if (empty($ids)) return 'N/A';
        $titles = RiOpportunityCluster::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->opportunity_cluster;
    }

    public function getHotelTypeTitlesAttribute()
    {
        if (!$this->hotel_type) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->hotel_type)));
        if (empty($ids)) return 'N/A';
        $titles = RiHotelType::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->hotel_type;
    }

    public function getKeysRangeTitlesAttribute()
    {
        if (!$this->keys_range) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->keys_range)));
        if (empty($ids)) return 'N/A';
        $titles = RiKeysRange::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->keys_range;
    }

    public function getBudgetRangeTitlesAttribute()
    {
        if (!$this->budget_range) return 'N/A';
        $ids = array_filter(array_map('trim', explode(',', $this->budget_range)));
        if (empty($ids)) return 'N/A';
        $titles = RiBudgetRange::whereIn('id', $ids)->pluck('title')->toArray();
        return !empty($titles) ? implode(', ', $titles) : $this->budget_range;
    }

    public function getHospitalityExperienceTitleAttribute()
    {
        if (!$this->hospitality_experience) return 'N/A';
        if (is_numeric($this->hospitality_experience)) {
            return RiHospitalityExperience::where('id', $this->hospitality_experience)->value('title') ?? $this->hospitality_experience;
        }
        return $this->hospitality_experience;
    }

    public function getTimelineTitleAttribute()
    {
        if (!$this->timeline) return 'N/A';
        if (is_numeric($this->timeline)) {
            return RiTimeline::where('id', $this->timeline)->value('title') ?? $this->timeline;
        }
        return $this->timeline;
    }

    public function getFundingStatusTitleAttribute()
    {
        if (!$this->funding_status) return 'N/A';
        if (is_numeric($this->funding_status)) {
            return RiFundingStatus::where('id', $this->funding_status)->value('title') ?? $this->funding_status;
        }
        return $this->funding_status;
    }

    public function getSeriousnessLevelTitleAttribute()
    {
        if (!$this->seriousness_level) return 'N/A';
        if (is_numeric($this->seriousness_level)) {
            return RiSeriousnessLevel::where('id', $this->seriousness_level)->value('title') ?? $this->seriousness_level;
        }
        return $this->seriousness_level;
    }
}
