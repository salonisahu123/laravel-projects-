<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTestCase extends Model
{
    protected $table = 'project_test_cases';

    protected $fillable = [
        'project_id',
        'module_id',
        'assigned_to',
        'task_id',
        'auth_id',
        'company_id',
        'test_case_code',
        'title',
        'testing_type',
        'execution_type',
        'priority',
        'severity',
        'deadline',
        'preconditions',
        'test_steps',
        'expected_result',
        'actual_result',
        'defect_notes',
        'defect_severity',
        'attachment',
        'status',
        'tested_by',
        'tested_at',
    ];

    protected $casts = [
        'deadline'  => 'date',
        'tested_at' => 'datetime',
    ];

    // Standard IT Testing Methods / Types dictionary
    public static array $testingTypes = [
        'functional'   => 'Functional Testing',
        'regression'   => 'Regression Testing',
        'smoke'        => 'Smoke / Sanity Testing',
        'integration'  => 'Integration Testing',
        'performance'  => 'Performance / Load Testing',
        'security'     => 'Security & Vulnerability Testing',
        'ui_ux'        => 'UI / Usability Testing',
        'api'          => 'API Testing',
        'uat'          => 'UAT (User Acceptance Testing)',
        'cross_browser'=> 'Cross-Browser / Device Testing',
    ];

    public static array $priorities = [
        'critical' => 'P1 - Critical',
        'high'     => 'P2 - High',
        'medium'   => 'P3 - Medium',
        'low'      => 'P4 - Low',
    ];

    public static array $severities = [
        'blocker'  => 'Blocker',
        'critical' => 'Critical',
        'major'    => 'Major',
        'minor'    => 'Minor',
        'trivial'  => 'Trivial',
    ];

    public static array $statuses = [
        'pending'     => 'Pending / Untested',
        'in_progress' => 'In Progress',
        'passed'      => 'Passed',
        'failed'      => 'Failed / Defect Found',
        'blocked'     => 'Blocked',
        'retest'      => 'Retest Required',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function module()
    {
        return $this->belongsTo(ProjectDevModule::class, 'module_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tester()
    {
        return $this->belongsTo(User::class, 'tested_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function getTestingTypeLabelAttribute(): string
    {
        return self::$testingTypes[$this->testing_type] ?? ucfirst($this->testing_type ?? 'Functional');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'passed'      => 'bg-success',
            'failed'      => 'bg-danger',
            'blocked'     => 'bg-warning text-dark',
            'in_progress' => 'bg-info text-dark',
            'retest'      => 'bg-primary',
            default       => 'bg-secondary',
        };
    }

    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'critical' => 'bg-danger',
            'high'     => 'bg-warning text-dark',
            'medium'   => 'bg-primary',
            'low'      => 'bg-secondary',
            default    => 'bg-light text-dark',
        };
    }

    public function getSeverityBadgeClassAttribute(): string
    {
        return match ($this->severity ?? $this->defect_severity) {
            'blocker'  => 'bg-dark text-white',
            'critical' => 'bg-danger',
            'major'    => 'bg-warning text-dark',
            'minor'    => 'bg-info text-dark',
            default    => 'bg-light text-dark border',
        };
    }
}
