<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceGoal extends Model
{
    use HasFactory;

    protected $table = 'performance_goals';

    protected $fillable = [
        'business_id',
        'title',
        'category',
        'description',
        'weightage',
        'target',
        'unit',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
