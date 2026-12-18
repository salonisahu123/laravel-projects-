<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceGoalScore extends Model
{
    use HasFactory;

    protected $table = 'employee_goal_scores';

    protected $fillable = [
        'business_id',
        'performance_review_id',
        'employee_id',
        'goal_id',
        'goal_title',
        'category',
        'weightage',
        'target',
        'achieved',
        'score',
        'weighted_score',
        'achievement_level',
        'reviewer_feedback',
    ];

    protected $casts = [
        'score' => 'float',
        'weighted_score' => 'float',
        'weightage' => 'integer',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function review()
    {
        return $this->belongsTo(PerformanceReview::class, 'performance_review_id');
    }

    public function goal()
    {
        return $this->belongsTo(PerformanceGoal::class, 'goal_id');
    }
}
