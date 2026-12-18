<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDevModule extends Model
{
    protected $table = 'project_dev_modules';

    protected $fillable = [
        'project_id',
        'task_id',
        'auth_id',
        'company_id',
        'module_name',
        'functionality_title',
        'description',
        'priority',
        'assigned_to',
        'start_date',
        'deadline',
        'status',
        'progress_percent',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'start_date'   => 'date',
        'deadline'     => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function testCases()
    {
        return $this->hasMany(ProjectTestCase::class, 'module_id')->orderByDesc('id');
    }

    public function getPassedCountAttribute(): int
    {
        return $this->testCases->where('status', 'passed')->count();
    }

    public function getFailedCountAttribute(): int
    {
        return $this->testCases->where('status', 'failed')->count();
    }

    public function getBlockedCountAttribute(): int
    {
        return $this->testCases->where('status', 'blocked')->count();
    }

    public function getPassRateAttribute(): float
    {
        $total = $this->testCases->count();
        if ($total === 0) return 0.0;
        return round(($this->passed_count / $total) * 100, 1);
    }
}
