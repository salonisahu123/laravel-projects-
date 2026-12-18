<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceAppraisalPeriod extends Model
{
    use HasFactory;

    protected $table = 'performance_appraisal_periods';

    protected $fillable = [
        'business_id',
        'period_name',
        'financial_year',
        'start_date',
        'end_date',
        'status',
        'description',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function reviews()
    {
        return $this->hasMany(PerformanceReview::class, 'appraisal_period_id');
    }
}
