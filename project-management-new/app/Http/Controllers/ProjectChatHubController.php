<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ClientDocument;
use App\Models\Feedback;
use App\Models\Permission;
use App\Models\Project;
use App\Models\ProjectMessage;
use App\Models\ProjectMessageReceipt;
use App\Models\Ticket;
use App\Models\User;
use App\Services\RealtimeNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProjectChatHubController extends Controller
{
    private function getUserPermission(User $authUser): ?Permission
    {
        return Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();
    }

    /**
     * Check whether the logged-in user can participate in a Ticket's internal team chat.
     * Clients NEVER have access to internal ticket chats.
     */
    private function authorizeTicketChat(Ticket $ticket, User $authUser): bool
    {
        if ($authUser->is_admin === 'CLI') {
            return false;
        }

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();
        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $ticketCompanyId = $ticket->company_id ?: 102;
            if ((int)$ticketCompanyId !== (int)$targetCompanyId) {
                return false;
            }
        }

        if ($authUser->is_admin === 'ADM') {
            return true;
        }

        $permission = $this->getUserPermission($authUser);
        if ($permission && $permission->all_ticket_view == 2) {
            return true;
        }

        $authId = (int)$authUser->id;
        if (
            (int)$ticket->staff_id === $authId
            || in_array($authId, $ticket->assigned_user_ids, true)
            || (int)$ticket->auth_id === $authId
            || (int)$ticket->assigned_by === $authId
        ) {
            return true;
        }

        return Feedback::where('ticket_id', $ticket->id)
            ->where('channel', 'internal')
            ->where(function ($q) use ($authId) {
                $q->where('auth_id', $authId)
                  ->orWhere('recipient_id', $authId);
            })
            ->exists();
    }

    /**
     * Format a Ticket internal Feedback record into the unified WhatsApp bubble payload.
     */
    private function formatTicketFeedback(Feedback $fb, int $authId): array
    {
        $ext = $fb->attachment ? strtolower(pathinfo($fb->attachment, PATHINFO_EXTENSION)) : '';
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
        $cleanFile = $fb->attachment ? basename($fb->attachment) : null;

        $dateLabel = '';
        $timeLabel = '';
        if ($fb->created_at) {
            if ($fb->created_at->isToday()) {
                $dateLabel = 'Today';
            } elseif ($fb->created_at->isYesterday()) {
                $dateLabel = 'Yesterday';
            } else {
                $dateLabel = $fb->created_at->format('d M Y');
            }
            $timeLabel = $fb->created_at->format('h:i A');
        }

        $senderRole = optional(optional($fb->auth)->role)->role_name
            ?? (($fb->auth && $fb->auth->is_admin === 'ADM') ? 'Admin' : 'Staff');

        return [
            'id'                        => (int)$fb->id,
            'source_type'               => 'ticket',
            'sender_id'                 => (int)$fb->auth_id,
            'sender_name'               => $fb->auth->name ?? $fb->sender_name ?? 'Team Member',
            'sender_role'               => $senderRole,
            'is_mine'                   => (int)$fb->auth_id === $authId,
            'is_former_member'          => false,
            'recipient_id'              => $fb->recipient_id ? (int)$fb->recipient_id : null,
            'recipient_name'            => $fb->recipient ? $fb->recipient->name : null,
            'message'                   => $fb->feedback,
            'attachment_url'            => $cleanFile ? asset('uploads/tickets/' . $cleanFile) : null,
            'attachment_download_url'   => $cleanFile ? route('tickets.downloadAttachment', $cleanFile) : null,
            'attachment_name'           => $cleanFile,
            'attachment_ext'            => $ext,
            'is_image'                  => $isImage,
            'tick_status'               => $fb->is_read ? 'read' : 'delivered',
            'deleted_for_everyone'      => false,
            'can_delete_for_everyone'   => false,
            'can_forward'               => false,
            'forwarded_from_channel'    => null,
            'forwarded_original_sender' => null,
            'date_label'                => $dateLabel,
            'time_label'                => $timeLabel,
        ];
    }

    /**
     * Build unified WhatsApp-style sidebar channels list:
     * 1. Project Team Groups (`source_type: 'project'`, `channel: 'team'`)
     * 2. Project Client Chats (`source_type: 'project'`, `channel: 'client'`)
     * 3. Ticket Internal Team Chats (`source_type: 'ticket'`, `channel: 'ticket_internal'`) — Staff & Admin only
     *
     * Clients ONLY see their own project's 'client' channels (when permitted), NEVER internal 'team' or 'ticket' chats!
     */
    private function buildProjectsChatSummary(User $authUser): array
    {
        $permission = $this->getUserPermission($authUser);
        $isAdmin    = $authUser->is_admin === 'ADM';
        $isClient   = $authUser->is_admin === 'CLI';
        $authId     = (int)$authUser->id;

        if ($isClient && !($permission && $permission->project_client_chat_access == 2)) {
            abort(403, 'Client chat access is not enabled for your role.');
        }

        $isCompany = $authUser->is_admin === 'COM';
        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $canViewAllProjectsChat = $isAdmin || $isCompany
            || (!$isClient && $permission && $permission->all_project_view == 2 && $permission->project_chat_access == 2);
        $hasRoleClientChat = $permission && $permission->project_client_chat_access == 2;

        $query = Project::with(['client', 'members.role']);

        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $query->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        if ($isClient) {
            $query->where('client_id', $authId);
        } elseif (!$canViewAllProjectsChat) {
            $query->where(function ($q) use ($authId) {
                $q->whereHas('members', fn($mq) => $mq->where('users.id', $authId))
                  ->orWhere('auth_id', $authId)
                  ->orWhereJsonContains('client_chat_member_ids', $authId);
            });
        }

        $projects = $query->orderByDesc('id')->get();
        $projectIds = $projects->pluck('id')->map(fn($id) => (int)$id)->all();

        $totalUnread = 0;
        $list = [];

        /* ==================== 1. PROJECT CHANNELS (TEAM + CLIENT) ==================== */
        if (!empty($projectIds)) {
            // Stamp pending receipts as delivered now that user is online
            ProjectMessageReceipt::whereIn('project_id', $projectIds)
                ->where('user_id', $authId)
                ->whereNull('delivered_at')
                ->update(['delivered_at' => now()]);

            $allMessages = ProjectMessage::with(['sender:id,name', 'deletedByUser:id,name'])
                ->whereIn('project_id', $projectIds)
                ->orderByDesc('id')
                ->get();

            // Group messages by "{project_id}_{channel}"
            $messagesByKey = [];
            foreach ($allMessages as $m) {
                $hiddenFor = is_array($m->deleted_for_users) ? array_map('intval', $m->deleted_for_users) : [];
                if (in_array($authId, $hiddenFor, true)) {
                    continue;
                }
                $ch = $m->chat_channel === 'client' ? 'client' : 'team';
                $messagesByKey[$m->project_id . '_' . $ch][] = $m;
            }

            foreach ($projects as $project) {
                $pid = (int)$project->id;
                $isClientProject = ($project->project_type === 'client' || !empty($project->client_id));
                $explicitClientChatIds = is_array($project->client_chat_member_ids)
                    ? array_map('intval', $project->client_chat_member_ids)
                    : [];
                $isMember = $project->members->contains('id', $authId) || (int)$project->auth_id === $authId;

                $canSeeTeamChannel = !$isClient && ($isAdmin || $isMember || $canViewAllProjectsChat);
                $canSeeClientChannel = $isClientProject && (
                    $isAdmin
                    || ($isClient && $hasRoleClientChat)
                    || (!$isClient && ($hasRoleClientChat || in_array($authId, $explicitClientChatIds, true)))
                );

                $channelsToBuild = [];
                if ($canSeeTeamChannel) $channelsToBuild[] = 'team';
                if ($canSeeClientChannel) $channelsToBuild[] = 'client';

                $words = preg_split('/\s+/', trim($project->project_name ?: 'P'));
                $initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                $logoUrl = ($project->project_logo && file_exists(public_path($project->project_logo)))
                    ? asset($project->project_logo)
                    : null;

                $activeMembers = $project->members->map(function ($mem) {
                    $avatar = ($mem->image && file_exists(public_path('uploads/employees/' . $mem->image)))
                        ? asset('uploads/employees/' . $mem->image)
                        : asset('assets/images/dummy-user.png');
                    return [
                        'id'     => (int)$mem->id,
                        'name'   => $mem->name,
                        'role'   => optional($mem->role)->role_name ?? 'Employee',
                        'avatar' => $avatar,
                    ];
                })->values()->all();

                foreach ($channelsToBuild as $ch) {
                    $key = $pid . '_' . $ch;
                    $projMsgs = $messagesByKey[$key] ?? [];
                    $lastMsg = $projMsgs[0] ?? null;

                    $unreadCount = 0;
                    foreach ($projMsgs as $m) {
                        if ($m->deleted_for_everyone || (int)$m->sender_id === $authId) continue;
                        $readBy = is_array($m->read_by) ? array_map('intval', $m->read_by) : [];
                        if (!in_array($authId, $readBy, true)) {
                            $unreadCount++;
                        }
                    }
                    $totalUnread += $unreadCount;

                    $previewText = $ch === 'client'
                        ? 'Client Chat — click to message ' . ($project->client->name ?? 'Client')
                        : 'No messages yet — click to start chatting';
                    $lastTimeLabel = '';
                    $lastActivityTs = $project->updated_at ? $project->updated_at->timestamp : 0;

                    if ($lastMsg) {
                        $senderFirst = (int)$lastMsg->sender_id === $authId
                            ? 'You'
                            : explode(' ', trim($lastMsg->sender->name ?? 'Team'))[0];

                        if ($lastMsg->deleted_for_everyone) {
                            $previewText = '🚫 Message deleted';
                        } elseif ($lastMsg->message) {
                            $prefix = $lastMsg->forwarded_from_channel === 'client' ? '↪ ' : '';
                            $snippet = mb_strimwidth(preg_replace('/\s+/', ' ', $lastMsg->message), 0, 48, '...');
                            $previewText = $prefix . $senderFirst . ': ' . $snippet;
                        } elseif ($lastMsg->attachment_name) {
                            $previewText = $senderFirst . ': 📎 ' . mb_strimwidth($lastMsg->attachment_name, 0, 40, '...');
                        } else {
                            $previewText = $senderFirst . ': Attachment';
                        }

                        if ($lastMsg->created_at) {
                            $lastActivityTs = $lastMsg->created_at->timestamp;
                            if ($lastMsg->created_at->isToday()) {
                                $lastTimeLabel = $lastMsg->created_at->format('h:i A');
                            } elseif ($lastMsg->created_at->isYesterday()) {
                                $lastTimeLabel = 'Yesterday';
                            } else {
                                $lastTimeLabel = $lastMsg->created_at->format('d M');
                            }
                        }
                    }

                    $list[] = [
                        'chat_key'             => $key,
                        'source_type'          => 'project',
                        'id'                   => $pid,
                        'channel'              => $ch,
                        'channel_label'        => $ch === 'client' ? 'Project • Client Chat' : 'Project • Team Group',
                        'ticket_code'          => null,
                        'linked_project_name'  => null,
                        'priority'             => null,
                        'ticket_status'        => null,
                        'can_forward'          => !$isClient && $ch === 'client' && $canSeeTeamChannel,
                        'project_name'         => $project->project_name,
                        'category_label'       => $project->category_label,
                        'category_badge_class' => $project->category_badge_class,
                        'project_status'       => ucfirst(str_replace('_', ' ', $project->project_status ?? 'pending')),
                        'client_name'          => $project->client->name ?? null,
                        'logo_url'             => $logoUrl,
                        'initials'             => $initials,
                        'members_count'        => count($activeMembers),
                        'members'              => $activeMembers,
                        'unread_count'         => $unreadCount,
                        'last_message_id'      => $lastMsg ? (int)$lastMsg->id : 0,
                        'last_message_preview' => $previewText,
                        'last_time_label'      => $lastTimeLabel,
                        'last_activity_ts'     => $lastActivityTs,
                        'has_messages'         => $lastMsg !== null,
                        'workspace_url'        => route('projects.workspace', $pid),
                    ];
                }
            }
        }

        /* ==================== 2. TICKET INTERNAL TEAM CHATS (NON-CLIENTS ONLY) ==================== */
        if (!$isClient) {
            $canViewAllTickets = $isAdmin || ($permission && $permission->all_ticket_view == 2);

            $ticketQuery = Ticket::with(['project:id,project_name']);

            if (!$isGlobal) {
                $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
                $ticketQuery->where('company_id', $targetCompanyId);
            }

            if ($canViewAllTickets) {
                $ticketsWithInternalMsgIds = Feedback::where('channel', 'internal')
                    ->distinct()
                    ->pluck('ticket_id')
                    ->map(fn($id) => (int)$id)
                    ->all();

                $ticketQuery->where(function ($q) use ($ticketsWithInternalMsgIds) {
                    $q->where('status', '!=', 'closed')
                      ->orWhereNull('status');
                    if (!empty($ticketsWithInternalMsgIds)) {
                        $q->orWhereIn('id', $ticketsWithInternalMsgIds);
                    }
                });
            } else {
                $userFeedbackTicketIds = Feedback::where('channel', 'internal')
                    ->where(function ($q) use ($authId) {
                        $q->where('auth_id', $authId)
                          ->orWhere('recipient_id', $authId);
                    })
                    ->distinct()
                    ->pluck('ticket_id')
                    ->map(fn($id) => (int)$id)
                    ->all();

                $ticketQuery->where(function ($q) use ($authId, $userFeedbackTicketIds) {
                    $q->where('staff_id', $authId)
                      ->orWhereJsonContains('assigned_staff_ids', $authId)
                      ->orWhereJsonContains('assigned_staff_ids', (string)$authId)
                      ->orWhere('auth_id', $authId)
                      ->orWhere('assigned_by', $authId);
                    if (!empty($userFeedbackTicketIds)) {
                        $q->orWhereIn('id', $userFeedbackTicketIds);
                    }
                });
            }

            $tickets = $ticketQuery->orderByDesc('id')->get();
            $ticketIds = $tickets->pluck('id')->map(fn($id) => (int)$id)->all();

            if (!empty($ticketIds)) {
                $allInternalFeedbacks = Feedback::with(['auth:id,name,role_id,is_admin', 'recipient:id,name'])
                    ->whereIn('ticket_id', $ticketIds)
                    ->where('channel', 'internal')
                    ->orderByDesc('id')
                    ->get();

                $feedbacksByTicket = [];
                foreach ($allInternalFeedbacks as $fb) {
                    $feedbacksByTicket[(int)$fb->ticket_id][] = $fb;
                }

                // Batch-load all internal participants (Assigned Staff + Admins) — NEVER include client email/phone
                $adminUsers = User::with('role')
                    ->where('is_admin', 'ADM')
                    ->when(!$isAdmin && $authUser->company_id, function ($q) use ($authUser) {
                        $q->where(function ($sub) use ($authUser) {
                            $sub->whereNull('company_id')->orWhere('company_id', $authUser->company_id);
                        });
                    })
                    ->get();
                $adminIds = $adminUsers->pluck('id')->map(fn($id) => (int)$id)->all();

                $neededUserIds = $adminIds;
                foreach ($tickets as $t) {
                    $neededUserIds = array_merge($neededUserIds, $t->assigned_user_ids);
                    if ($t->auth_id) $neededUserIds[] = (int)$t->auth_id;
                    if ($t->assigned_by) $neededUserIds[] = (int)$t->assigned_by;
                }
                $neededUserIds = array_values(array_unique(array_filter($neededUserIds)));

                $staffMap = User::with('role')
                    ->whereIn('id', $neededUserIds)
                    ->where('is_admin', '!=', 'CLI')
                    ->get()
                    ->keyBy('id');

                foreach ($tickets as $ticket) {
                    $tid = (int)$ticket->id;
                    $rawFeedbacks = $feedbacksByTicket[$tid] ?? [];

                    $visibleFeedbacks = [];
                    foreach ($rawFeedbacks as $fb) {
                        if ($isAdmin || empty($fb->recipient_id) || (int)$fb->recipient_id === $authId || (int)$fb->auth_id === $authId) {
                            $visibleFeedbacks[] = $fb;
                        }
                    }

                    $unreadCount = 0;
                    foreach ($visibleFeedbacks as $fb) {
                        if (
                            !$fb->is_read
                            && (int)$fb->auth_id !== $authId
                            && (empty($fb->recipient_id) || (int)$fb->recipient_id === $authId)
                        ) {
                            $unreadCount++;
                        }
                    }
                    $totalUnread += $unreadCount;

                    $lastFb = $visibleFeedbacks[0] ?? null;
                    $previewText = 'Ticket internal chat — click to reply to team';
                    $lastTimeLabel = '';
                    $lastActivityTs = $ticket->updated_at ? $ticket->updated_at->timestamp : 0;

                    if ($lastFb) {
                        $senderFirst = (int)$lastFb->auth_id === $authId
                            ? 'You'
                            : explode(' ', trim($lastFb->auth->name ?? $lastFb->sender_name ?? 'Team'))[0];

                        $toTag = '';
                        if (!empty($lastFb->recipient_id)) {
                            $recName = (int)$lastFb->recipient_id === $authId
                                ? 'You'
                                : explode(' ', trim($lastFb->recipient->name ?? 'Staff'))[0];
                            $toTag = ' → @' . $recName;
                        }

                        if (!empty($lastFb->feedback)) {
                            $snippet = mb_strimwidth(preg_replace('/\s+/', ' ', $lastFb->feedback), 0, 44, '...');
                            $previewText = $senderFirst . $toTag . ': ' . $snippet;
                        } elseif (!empty($lastFb->attachment)) {
                            $previewText = $senderFirst . $toTag . ': 📎 ' . mb_strimwidth(basename($lastFb->attachment), 0, 36, '...');
                        } else {
                            $previewText = $senderFirst . $toTag . ': New message';
                        }

                        if ($lastFb->created_at) {
                            $lastActivityTs = $lastFb->created_at->timestamp;
                            if ($lastFb->created_at->isToday()) {
                                $lastTimeLabel = $lastFb->created_at->format('h:i A');
                            } elseif ($lastFb->created_at->isYesterday()) {
                                $lastTimeLabel = 'Yesterday';
                            } else {
                                $lastTimeLabel = $lastFb->created_at->format('d M');
                            }
                        }
                    }

                    // Build safe internal member list (no client email/phone ever exposed)
                    $participantIds = array_values(array_unique(array_filter(array_merge(
                        $ticket->assigned_user_ids,
                        $adminIds,
                        $ticket->auth_id ? [(int)$ticket->auth_id] : [],
                        $ticket->assigned_by ? [(int)$ticket->assigned_by] : []
                    ))));

                    $ticketMembers = [];
                    foreach ($participantIds as $pidMem) {
                        $u = $staffMap->get($pidMem);
                        if (!$u) continue;
                        $avatar = ($u->image && file_exists(public_path('uploads/employees/' . $u->image)))
                            ? asset('uploads/employees/' . $u->image)
                            : asset('assets/images/dummy-user.png');
                        $ticketMembers[] = [
                            'id'     => (int)$u->id,
                            'name'   => $u->name,
                            'role'   => optional($u->role)->role_name ?? ($u->is_admin === 'ADM' ? 'Admin' : 'Staff'),
                            'avatar' => $avatar,
                        ];
                    }

                    $ticketCode = $ticket->ticket_id ?: ('TKT-' . $tid);
                    $linkedProj = $ticket->project->project_name ?? ($ticket->project_name ?: null);
                    $subjectTitle = trim((string)($ticket->subject ?: ($ticket->title ?: ('Ticket #' . $ticketCode))));

                    $list[] = [
                        'chat_key'             => 'ticket_' . $tid,
                        'source_type'          => 'ticket',
                        'id'                   => $tid,
                        'channel'              => 'ticket_internal',
                        'channel_label'        => 'Ticket • #' . $ticketCode,
                        'ticket_code'          => $ticketCode,
                        'linked_project_name'  => $linkedProj,
                        'priority'             => strtoupper((string)($ticket->priority ?: 'normal')),
                        'ticket_status'        => ucfirst(str_replace('_', ' ', (string)($ticket->status ?: 'pending'))),
                        'can_forward'          => false,
                        'project_name'         => $subjectTitle,
                        'category_label'       => $linkedProj ?: 'Support Ticket',
                        'category_badge_class' => 'bg-warning-subtle text-dark border',
                        'project_status'       => ucfirst(str_replace('_', ' ', (string)($ticket->status ?: 'pending'))),
                        'client_name'          => null,
                        'logo_url'             => null,
                        'initials'             => 'TK',
                        'members_count'        => count($ticketMembers),
                        'members'              => $ticketMembers,
                        'unread_count'         => $unreadCount,
                        'last_message_id'      => $lastFb ? (int)$lastFb->id : 0,
                        'last_message_preview' => $previewText,
                        'last_time_label'      => $lastTimeLabel,
                        'last_activity_ts'     => $lastActivityTs,
                        'has_messages'         => $lastFb !== null,
                        'workspace_url'        => route('ticket.show', $tid),
                    ];
                }
            }
        }

        // Strict WhatsApp Recent-First Ordering across Projects + Tickets combined:
        // Active conversations with latest message timestamps always float to the top!
        usort($list, function ($a, $b) {
            if ($a['has_messages'] !== $b['has_messages']) {
                return $b['has_messages'] <=> $a['has_messages'];
            }
            if ($a['last_activity_ts'] !== $b['last_activity_ts']) {
                return $b['last_activity_ts'] <=> $a['last_activity_ts'];
            }
            if ($a['last_message_id'] !== $b['last_message_id']) {
                return $b['last_message_id'] <=> $a['last_message_id'];
            }
            return $b['id'] <=> $a['id'];
        });

        return [
            'projects'     => $list,
            'total_unread' => $totalUnread,
        ];
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $summary = $this->buildProjectsChatSummary($authUser);

        $validKeys   = array_column($summary['projects'], 'chat_key');
        $reqTicketId = (int)$request->query('ticket_id', 0);
        $reqProjId   = (int)$request->query('project_id', 0);
        $reqChannel  = $request->query('channel') === 'client' ? 'client' : ($authUser->is_admin === 'CLI' ? 'client' : 'team');

        $initialChatKey = '';
        if ($reqTicketId > 0 && in_array('ticket_' . $reqTicketId, $validKeys, true)) {
            $initialChatKey = 'ticket_' . $reqTicketId;
        } elseif ($reqProjId > 0 && in_array($reqProjId . '_' . $reqChannel, $validKeys, true)) {
            $initialChatKey = $reqProjId . '_' . $reqChannel;
        } elseif ($reqProjId > 0) {
            $matchByProj = collect($summary['projects'])
                ->first(fn($item) => ($item['source_type'] ?? 'project') === 'project' && (int)$item['id'] === $reqProjId);
            $initialChatKey = $matchByProj ? $matchByProj['chat_key'] : ($validKeys[0] ?? '');
        } else {
            $initialChatKey = $validKeys[0] ?? '';
        }

        $shareDoc = null;
        if ($request->filled('share_doc_id')) {
            $shareDoc = ClientDocument::with('client')->find($request->query('share_doc_id'));
        }

        return view('chat.index', [
            'chatProjects'   => $summary['projects'],
            'totalUnread'    => $summary['total_unread'],
            'initialChatKey' => $initialChatKey,
            'isAdmin'        => $authUser->is_admin === 'ADM',
            'isClient'       => $authUser->is_admin === 'CLI',
            'authUser'       => $authUser,
            'shareDoc'       => $shareDoc,
        ]);
    }

    /**
     * Ultra-fast unread chat counter (Projects Team + Client Chats + Ticket Internal Chats)
     * used both for immediate server-side sidebar badge render on every page AND 4-second live polling.
     */
    public static function getUnreadChatCount(?User $authUser): array
    {
        if (!$authUser) {
            return ['total_unread' => 0, 'project_unread' => 0, 'ticket_unread' => 0];
        }

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id);
            })
            ->first();

        $isAdmin  = $authUser->is_admin === 'ADM';
        $isClient = $authUser->is_admin === 'CLI';
        $authId   = (int)$authUser->id;

        if ($isClient && !($permission && $permission->project_client_chat_access == 2)) {
            return ['total_unread' => 0, 'project_unread' => 0, 'ticket_unread' => 0];
        }

        $isCompany = $authUser->is_admin === 'COM';
        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $canViewAllProjectsChat = $isAdmin || $isCompany
            || (!$isClient && $permission && $permission->all_project_view == 2 && $permission->project_chat_access == 2);
        $hasRoleClientChat = $permission && $permission->project_client_chat_access == 2;

        // 1. Accessible Projects (lightweight columns only)
        $projQuery = Project::select(['id', 'project_type', 'client_id', 'auth_id', 'client_chat_member_ids']);

        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $projQuery->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        if ($isClient) {
            $projQuery->where('client_id', $authId);
        } elseif (!$canViewAllProjectsChat) {
            $projQuery->where(function ($q) use ($authId) {
                $q->whereHas('members', fn($mq) => $mq->where('users.id', $authId))
                  ->orWhere('auth_id', $authId)
                  ->orWhereJsonContains('client_chat_member_ids', $authId);
            });
        }

        $projects = $projQuery->get();
        $projectIds = $projects->pluck('id')->map(fn($id) => (int)$id)->all();

        $projectUnread = 0;
        if (!empty($projectIds)) {
            $memberProjectIds = DB::table('project_members')
                ->where('member_id', $authId)
                ->whereIn('project_id', $projectIds)
                ->pluck('project_id')
                ->map(fn($id) => (int)$id)
                ->flip()
                ->all();

            $allowedChannels = [];
            foreach ($projects as $project) {
                $pid = (int)$project->id;
                $isClientProject = ($project->project_type === 'client' || !empty($project->client_id));
                $explicitClientChatIds = is_array($project->client_chat_member_ids)
                    ? array_map('intval', $project->client_chat_member_ids)
                    : [];
                $isMember = isset($memberProjectIds[$pid]) || (int)$project->auth_id === $authId;

                if (!$isClient && ($isAdmin || $isMember || $canViewAllProjectsChat)) {
                    $allowedChannels[$pid . '_team'] = true;
                }
                if ($isClientProject && (
                    $isAdmin
                    || ($isClient && $hasRoleClientChat)
                    || (!$isClient && ($hasRoleClientChat || in_array($authId, $explicitClientChatIds, true)))
                )) {
                    $allowedChannels[$pid . '_client'] = true;
                }
            }

            if (!empty($allowedChannels)) {
                $msgs = ProjectMessage::select(['project_id', 'chat_channel', 'read_by', 'deleted_for_users'])
                    ->whereIn('project_id', $projectIds)
                    ->where('sender_id', '!=', $authId)
                    ->where(function ($q) {
                        $q->where('deleted_for_everyone', false)
                          ->orWhereNull('deleted_for_everyone');
                    })
                    ->get();

                foreach ($msgs as $m) {
                    $ch = $m->chat_channel === 'client' ? 'client' : 'team';
                    if (!isset($allowedChannels[((int)$m->project_id) . '_' . $ch])) {
                        continue;
                    }
                    $hiddenFor = is_array($m->deleted_for_users) ? array_map('intval', $m->deleted_for_users) : [];
                    if (in_array($authId, $hiddenFor, true)) {
                        continue;
                    }
                    $readBy = is_array($m->read_by) ? array_map('intval', $m->read_by) : [];
                    if (!in_array($authId, $readBy, true)) {
                        $projectUnread++;
                    }
                }
            }
        }

        // 2. Accessible Ticket Internal Team Chats (non-Clients only)
        $ticketUnread = 0;
        if (!$isClient) {
            $canViewAllTickets = $isAdmin || ($permission && $permission->all_ticket_view == 2);

            if ($canViewAllTickets) {
                $ticketUnread = Feedback::where('channel', 'internal')
                    ->whereHas('ticket', function ($tq) use ($isGlobal, $activeCompanyId, $authUser) {
                        if (!$isGlobal) {
                            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
                            $tq->where('company_id', $targetCompanyId);
                        }
                    })
                    ->where('is_read', false)
                    ->where('auth_id', '!=', $authId)
                    ->where(function ($q) use ($authId) {
                        $q->whereNull('recipient_id')
                          ->orWhere('recipient_id', $authId);
                    })
                    ->count();
            } else {
                $userFeedbackTicketIds = Feedback::where('channel', 'internal')
                    ->where(function ($q) use ($authId) {
                        $q->where('auth_id', $authId)
                          ->orWhere('recipient_id', $authId);
                    })
                    ->distinct()
                    ->pluck('ticket_id')
                    ->map(fn($id) => (int)$id)
                    ->all();

                $ticketSubQuery = Ticket::query();
                if (!$isGlobal) {
                    $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
                    $ticketSubQuery->where('company_id', $targetCompanyId);
                }

                $accessibleTicketIds = $ticketSubQuery->where(function ($q) use ($authId, $userFeedbackTicketIds) {
                    $q->where('staff_id', $authId)
                      ->orWhereJsonContains('assigned_staff_ids', $authId)
                      ->orWhereJsonContains('assigned_staff_ids', (string)$authId)
                      ->orWhere('auth_id', $authId)
                      ->orWhere('assigned_by', $authId);
                    if (!empty($userFeedbackTicketIds)) {
                        $q->orWhereIn('id', $userFeedbackTicketIds);
                    }
                })->pluck('id')->map(fn($id) => (int)$id)->all();

                if (!empty($accessibleTicketIds)) {
                    $ticketUnread = Feedback::whereIn('ticket_id', $accessibleTicketIds)
                        ->where('channel', 'internal')
                        ->where('is_read', false)
                        ->where('auth_id', '!=', $authId)
                        ->where(function ($q) use ($authId) {
                            $q->whereNull('recipient_id')
                              ->orWhere('recipient_id', $authId);
                        })
                        ->count();
                }
            }
        }

        return [
            'total_unread'   => $projectUnread + $ticketUnread,
            'project_unread' => $projectUnread,
            'ticket_unread'  => $ticketUnread,
        ];
    }

    public function unreadCount()
    {
        $counts = self::getUnreadChatCount(Auth::user());

        return response()->json([
            'success'        => true,
            'total_unread'   => $counts['total_unread'],
            'project_unread' => $counts['project_unread'],
            'ticket_unread'  => $counts['ticket_unread'],
        ]);
    }

    public function summary()
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission($authUser);
        if ($authUser->is_admin === 'CLI' && !($permission && $permission->project_client_chat_access == 2)) {
            return response()->json([
                'success'      => true,
                'projects'     => [],
                'total_unread' => 0,
            ]);
        }

        $summary = $this->buildProjectsChatSummary($authUser);

        return response()->json([
            'success'      => true,
            'projects'     => $summary['projects'],
            'total_unread' => $summary['total_unread'],
        ]);
    }

    /**
     * Fetch internal team messages for a specific Ticket inside the unified Chats Hub.
     * Automatically marks unread messages & matching ticket_chat bell notifications as read.
     */
    public function fetchTicketMessages(Request $request, Ticket $ticket)
    {
        $authUser = Auth::user();
        if (!$this->authorizeTicketChat($ticket, $authUser)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to this ticket chat.'], 403);
        }

        $authId = (int)$authUser->id;
        $isAdmin = $authUser->is_admin === 'ADM';
        $afterId = (int)$request->query('after_id', 0);

        // Mark unread internal feedbacks directed to this user (or team broadcast) as read
        Feedback::where('ticket_id', $ticket->id)
            ->where('channel', 'internal')
            ->where('auth_id', '!=', $authId)
            ->where(function ($q) use ($authId) {
                $q->where('recipient_id', $authId)
                  ->orWhereNull('recipient_id');
            })
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        // Auto-clear matching bell notifications so unread notification count drops immediately
        try {
            DB::table('notifications')
                ->where('receiver_id', $authId)
                ->where('is_read', 0)
                ->where('type', 'ticket_chat')
                ->where(function ($q) use ($ticket) {
                    $q->where('source', '/project-chats?ticket_id=' . $ticket->id)
                      ->orWhere('source', '/ticket/' . $ticket->id);
                })
                ->update([
                    'is_read'    => 1,
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
        }

        $msgQuery = Feedback::with(['auth.role', 'recipient:id,name'])
            ->where('ticket_id', $ticket->id)
            ->where('channel', 'internal');

        if (!$isAdmin) {
            $msgQuery->where(function ($q) use ($authId) {
                $q->whereNull('recipient_id')
                  ->orWhere('recipient_id', $authId)
                  ->orWhere('auth_id', $authId);
            });
        }

        if ($afterId > 0) {
            $msgQuery->where('id', '>', $afterId);
        }

        $rows = $msgQuery->orderBy('id')->get();
        $formatted = $rows->map(fn($fb) => $this->formatTicketFeedback($fb, $authId))->values()->all();

        // Live tick updates for the user's own sent messages on this ticket
        $ownTicks = Feedback::where('ticket_id', $ticket->id)
            ->where('channel', 'internal')
            ->where('auth_id', $authId)
            ->pluck('is_read', 'id')
            ->map(fn($isRead) => $isRead ? 'read' : 'delivered')
            ->toArray();

        return response()->json([
            'success'      => true,
            'messages'     => $formatted,
            'tick_updates' => $ownTicks,
        ]);
    }

    /**
     * Reply directly to a Ticket's internal team chat from the unified Chats Hub.
     * Writes to `ticket_feedbacks` (`channel = 'internal'`) so it syncs 2-way with `/ticket/{id}`!
     */
    public function sendTicketMessage(Request $request, Ticket $ticket)
    {
        $authUser = Auth::user();
        if (!$this->authorizeTicketChat($ticket, $authUser)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to this ticket chat.'], 403);
        }

        $request->validate([
            'message'      => 'nullable|string|max:5000',
            'recipient_id' => 'nullable|integer|exists:users,id',
            'attachment'   => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,zip|max:10240',
        ]);

        $messageText = trim((string)$request->input('message', ''));
        $hasFile = $request->hasFile('attachment');

        if ($messageText === '' && !$hasFile) {
            return response()->json(['success' => false, 'message' => 'Please enter a message or attach a file.'], 422);
        }

        $fileName = null;
        if ($hasFile) {
            $file = $request->file('attachment');
            $uploadDir = public_path('uploads/tickets');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }
            $origName = $file->getClientOriginalName();
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            if ($messageText === '') {
                $messageText = '📎 Shared file: ' . $origName;
            }
        }

        $recipientId = $request->filled('recipient_id') ? (int)$request->input('recipient_id') : null;
        $recipientUser = $recipientId ? User::where('id', $recipientId)->where('is_admin', '!=', 'CLI')->first() : null;
        $finalRecipientId = $recipientUser ? (int)$recipientUser->id : null;

        $feedbackCompanyId = $ticket->company_id ?: (\App\Services\TenantManager::getActiveCompanyId() ?: 102);

        $feedback = Feedback::create([
            'auth_id'      => $authUser->id,
            'recipient_id' => $finalRecipientId,
            'company_id'   => $feedbackCompanyId,
            'ticket_id'    => $ticket->id,
            'sender_name'  => $authUser->name,
            'sender_type'  => 'staff',
            'channel'      => 'internal',
            'feedback'     => $messageText,
            'attachment'   => $fileName,
            'is_read'      => false,
            'read_at'      => null,
        ]);

        $ticket->touch();

        $targetDesc = $recipientUser ? " to @{$recipientUser->name}" : ' to @All Team';
        Activity::create([
            'auth_id'     => $authUser->id,
            'company_id'  => $feedbackCompanyId,
            'table_name'  => 'tickets',
            'table_id'    => $ticket->id,
            'operation'   => 'internal_chat',
            'description' => "Internal employee reply posted from Chats Hub by {$authUser->name}{$targetDesc}" . ($fileName ? " with attachment ({$fileName})" : ''),
        ]);

        // Notify targeted recipient OR all assigned ticket staff + Admins + ticket creator
        try {
            $notifyIds = $finalRecipientId
                ? [$finalRecipientId]
                : array_merge(
                    $ticket->assigned_user_ids,
                    User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->all(),
                    $ticket->auth_id ? [(int)$ticket->auth_id] : []
                );
            $notifyIds = array_values(array_unique(array_filter(
                array_map('intval', $notifyIds),
                fn($id) => $id > 0 && $id !== (int)$authUser->id
            )));

            if (!empty($notifyIds)) {
                RealtimeNotificationService::notifyUsers(
                    $notifyIds,
                    '🎫 Ticket #' . ($ticket->ticket_id ?: $ticket->id) . ' — ' . $authUser->name,
                    Str::limit($messageText, 120),
                    'ticket_chat',
                    '/project-chats?ticket_id=' . $ticket->id,
                    $authUser->id,
                    $feedbackCompanyId
                );
            }
        } catch (\Throwable $e) {
        }

        $feedback->load(['auth.role', 'recipient:id,name']);

        return response()->json([
            'success' => true,
            'message' => $this->formatTicketFeedback($feedback, (int)$authUser->id),
        ]);
    }
}
