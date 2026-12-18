<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $table = 'employee_performance_reviews';

    protected $fillable = [
        'business_id',
        'employee_id',
        'appraisal_period_id',
        'reviewer_id',
        'self_rating',
        'manager_rating',
        'final_score',
        'rating_band',
        'recommendation',
        'status',
        'review_date',
        'remarks',
    ];

    protected $casts = [
        'self_rating' => 'float',
        'manager_rating' => 'float',
        'final_score' => 'float',
        'review_date' => 'date',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(Employee::class, 'reviewer_id');
    }

    public function appraisalPeriod()
    {
        return $this->belongsTo(PerformanceAppraisalPeriod::class, 'appraisal_period_id');
    }

    public function goalScores()
    {
        return $this->hasMany(PerformanceGoalScore::class, 'performance_review_id');
    }
}
