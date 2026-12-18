<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [

        // core
        'ticket_id',
        'access_token',
        'title',
        'subject',
        'description',
        'file',

        // creator
        'auth_id',
        'client_name',
        'created_by_role',
        'ticket_creator_id',

        // assignment
        'staff_id',
        'assigned_staff_ids',
        'assigned_by',
        'reassigned_to',
        'reassign_reason',

        // project & department
        'project_id',
        'project_name',
        'department_id',

        // type & priority
        'ticket_type',
        'priority',

        // contact
        'email',
        'mobile_no',

        // status flow
        'status',
        'client_status',

        // chat / actions
        'close_reply',
        'resolution_note',
        'reopen_reason',
        'hold_reason',

        // activity
        'activity_log',

        // time tracking
        'started_at',
        'resolved_at',
        'closed_at',
        'response_time',
        'total_time',
    ];

    protected $casts = [
        'assigned_staff_ids' => 'array',
    ];

    /**
     * Get all assigned users as Eloquent collection.
     */
    public function getAssignedStaffMembersAttribute()
    {
        $ids = $this->assigned_user_ids;
        if (empty($ids)) {
            return collect();
        }
        return User::whereIn('id', $ids)->get();
    }

    /**
     * Get array of all assigned user IDs (unique).
     */
    public function getAssignedUserIdsAttribute(): array
    {
        $ids = [];
        if (!empty($this->assigned_staff_ids)) {
            $raw = $this->assigned_staff_ids;
            $decoded = is_array($raw) ? $raw : json_decode($raw, true);
            if (is_array($decoded)) {
                $ids = array_map('intval', $decoded);
            }
        }
        if (!empty($this->staff_id) && !in_array((int)$this->staff_id, $ids)) {
            $ids[] = (int)$this->staff_id;
        }
        return array_values(array_unique(array_filter($ids)));
    }

    /**
     * Determine if a user (or current authenticated user) has permission
     * to view confidential client contact details (name, email, mobile).
     *
     * Rule: Only Super Admins have overall visibility to client and employee personal contact details (Email, Phone).
     * Employees and Clients cannot view confidential contact information (only Name is displayed).
     */
    public function canUserViewClient($user = null): bool
    {
        $u = $user ?? \Illuminate\Support\Facades\Auth::user();
        if (!$u) {
            return false;
        }

        // ONLY Super Admins have full contact visibility
        return in_array(strtoupper((string)($u->is_admin ?? '')), ['ADM', 'SUPERADMIN', '1']);
    }

    /**
     * Determine if a user can reply to client queries via the official tech email gateway.
     * Super Admins and Assigned Engineers can reply.
     */
    public function canUserReplyToClient($user = null): bool
    {
        $u = $user ?? \Illuminate\Support\Facades\Auth::user();
        if (!$u) {
            return false;
        }

        // Super Admins can reply
        if (in_array(strtoupper((string)($u->is_admin ?? '')), ['ADM', 'SUPERADMIN', '1'])) {
            return true;
        }

        // Assigned staff members can reply
        $userId = (int)$u->id;
        if (in_array($userId, $this->assigned_user_ids)) {
            return true;
        }

        return false;
    }

    /*
    |---------------------------------------
    | Relationships
    |---------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }
    

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function reassignedTo()
    {
        return $this->belongsTo(User::class, 'reassigned_to');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
        public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'ticket_id')->latest();
    }

    /*
    |---------------------------------------
    | Accessors
    |---------------------------------------
    */

    public function getTotalTimeFormattedAttribute()
    {
        $minutes = $this->total_time ?? 0;

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        return $hours . " hrs " . $mins . " min";
    }

    /*
    |---------------------------------------
    | Status Helpers
    |---------------------------------------
    */

    public function isOpen()
    {
        return in_array($this->status, ['pending', 'assigned', 'in_progress']);
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function isResolved()
    {
        return $this->status === 'resolved';
    }

    /*
    |---------------------------------------
    | Creator Type Helpers
    |---------------------------------------
    */

    public function isClientTicket()
    {
        return $this->ticket_creator_id == 4;
    }

    public function isEmployeeTicket()
    {
        return $this->ticket_creator_id == 3;
    }

    public function isAdminTicket()
    {
        return $this->ticket_creator_id == 1;
    }

    public function creatorTypeLabel()
    {
        return match ($this->ticket_creator_id) {
            1 => 'Admin',
            3 => 'Employee',
            4 => 'Client',
            default => 'Unknown'
        };
    }
}