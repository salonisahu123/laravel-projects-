<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Message;
use App\Models\AuditLog;
use App\Models\PortalCredential;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'company_id',
        'client_id',
        'project_type',
        'ec_project_classification',
        'project_name',
        'stage_id',
        'status',
        'application_id_parivesh',
        'application_id_mppcb',
        'mppcb_pcb_id',
        'expected_completion_date',
        'assigned_staff_ids',
        'notes',
        'query_text',
        'query_response',
        'query_status',
        'query_responded_at',
        'submission_portal',
        'submitted_at',
        'submitted_by',
        'submission_receipt',
        'portal_status',
        'portal_status_updated_at',
        'portal_remarks',
        'final_decision',
        'decision_date',
        'decision_file',
        'decision_remarks',
        'closed_at',
        'closed_by',
        'reopened_at',
        'reopened_by',
        'reopen_reason',
        'reopened_stage_id',
        'portal_sync_attempted_at',
        'portal_reference_id',

    ];

  protected $casts = [
    'expected_completion_date' => 'date',
    'assigned_staff_ids' => 'array',

    'submitted_at' => 'date',
    'decision_date' => 'date',
    'portal_status_updated_at' => 'datetime',
    'closed_at' => 'datetime',
];

    /*
    |--------------------------
    | RELATIONSHIPS
    |--------------------------
    */

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
        public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'project_id');
    }

    public function stageRelation()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'project_id')
            ->whereNull('deleted_at');
    }

    // public function assignedStaff()
    // {
    //     return User::whereIn('id', $this->assigned_staff_ids ?? []);
    // }
    
        public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
    
        public function messages()
    {
        return $this->hasMany(Message::class, 'project_id')
            ->latest();
    }

    public function conversation()
    {
        return $this->hasOne(Conversation::class, 'project_id');
    }
    
       public function staffList()
    {
        return collect();
    }

        public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

        public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

        public function reopenedBy()
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    public function reopenedStage()
    {
        return $this->belongsTo(Stage::class, 'reopened_stage_id');
    }

    public function portalCredentials()
    {
        return $this->hasMany(PortalCredential::class, 'project_id');
    }

    public function portalCredential()
    {
        return $this->hasOne(PortalCredential::class, 'project_id');
    }

}

