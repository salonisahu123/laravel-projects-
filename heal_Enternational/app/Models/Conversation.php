<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Project;
use App\Models\Message;
use App\Models\User;
use App\Models\ConversationParticipant;

class Conversation extends Model
{
    use HasFactory;

    protected $table = 'conversations';

    protected $fillable = [
        'project_id',
        'title',
        'type',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'conversation_id');
    }

    public function participants()
    {
        return $this->hasMany(ConversationParticipant::class, 'conversation_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_participants', 'conversation_id', 'user_id')
            ->withPivot('last_read_message_id', 'last_read_at')
            ->withTimestamps();
    }

    /**
     * Resolves a conversation by Conversation ID or Project ID, ensuring seamless compatibility.
     */
    public static function resolve($id)
    {
        $conversation = static::find($id);
        if ($conversation) {
            return $conversation;
        }

        // Check if ID is a Project ID
        $project = Project::find($id);
        if ($project) {
            $conversation = static::firstOrCreate(
                ['project_id' => $project->id],
                [
                    'title' => $project->project_name ?? ('Project #' . $project->id),
                    'type' => 'project',
                ]
            );

            // Sync any existing messages of this project to this conversation if not set
            Message::where('project_id', $project->id)
                ->whereNull('conversation_id')
                ->update(['conversation_id' => $conversation->id]);

            return $conversation;
        }

        return null;
    }

    /**
     * Check if a given user has access to this conversation
     */
    public function canAccess(User $user): bool
    {
        // Super Admin has full access
        if ($user->role_id == 1) {
            return true;
        }

        // Direct participant check
        if ($this->participants()->where('user_id', $user->id)->exists()) {
            return true;
        }

        // If linked to a project
        if ($this->project_id && $this->project) {
            $project = $this->project;

            // Client check
            if ($project->client_id == $user->id) {
                return true;
            }

            if ($project->company && $project->company->client_user_id == $user->id) {
                return true;
            }

            // Staff check
            $staffIds = $project->assigned_staff_ids ?? [];
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true) ?: [];
            }
            if (in_array((string)$user->id, array_map('strval', $staffIds))) {
                return true;
            }

            // Other internal staff/admin roles
            if ($user->role_id != 4) {
                return true;
            }
        }

        return false;
    }
}
