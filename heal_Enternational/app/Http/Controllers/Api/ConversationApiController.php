<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Message;
use App\Models\MessageReadReceipt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConversationApiController extends Controller
{
    /**
     * PATCH /api/messages/:messageId/read
     * Mark a message as read by the logged-in user
     */
    public function markMessageRead($messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $message = Message::with(['conversation', 'project.company'])->find($messageId);

            if (!$message) {
                return response()->json([
                    'status' => false,
                    'message' => 'Message not found'
                ], 404);
            }

            // Resolve conversation if missing
            $conversation = $message->conversation;
            if (!$conversation && $message->project_id) {
                $conversation = Conversation::resolve($message->project_id);
                if ($conversation) {
                    $message->conversation_id = $conversation->id;
                    $message->save();
                }
            }

            // Check authorization
            if ($conversation && !$conversation->canAccess($user)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized to access this message'
                ], 403);
            }

            $readAt = now();

            // If user is the sender
            if ($message->sender_user_id == $user->id) {
                $receipt = MessageReadReceipt::firstOrCreate(
                    [
                        'message_id' => $message->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'read_at' => $message->created_at ?? $readAt,
                    ]
                );
            } else {
                $receipt = MessageReadReceipt::updateOrCreate(
                    [
                        'message_id' => $message->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'read_at' => $readAt,
                    ]
                );

                // Update legacy read flags for backward compatibility
                if ($user->role_id == 4) {
                    $message->update(['is_read_by_client' => 1]);
                } else {
                    $message->update(['is_read_by_staff' => 1]);
                }
            }

            // Update participant tracking if conversation exists
            if ($conversation) {
                $participant = ConversationParticipant::firstOrNew([
                    'conversation_id' => $conversation->id,
                    'user_id' => $user->id,
                ]);

                if (!$participant->last_read_message_id || $participant->last_read_message_id < $message->id) {
                    $participant->last_read_message_id = $message->id;
                    $participant->last_read_at = $readAt;
                }
                $participant->save();
            }

            return response()->json([
                'status' => true,
                'message' => 'Message marked as read',
                'data' => [
                    'message_id' => (int) $message->id,
                    'conversation_id' => $conversation ? (int) $conversation->id : ($message->project_id ? (int) $message->project_id : null),
                    'user_id' => (int) $user->id,
                    'read_at' => $receipt->read_at ? $receipt->read_at->toISOString() : $readAt->toISOString(),
                    'is_read' => true,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PATCH /api/conversations/:conversationId/read
     * Mark all unread messages in a conversation as read
     */
    public function markConversationRead($conversationId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $conversation = Conversation::resolve($conversationId);
            if (!$conversation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Conversation not found'
                ], 404);
            }

            if (!$conversation->canAccess($user)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized to access this conversation'
                ], 403);
            }

            // Find all messages in this conversation where sender is not the current user
            $messages = Message::where(function ($q) use ($conversation) {
                $q->where('conversation_id', $conversation->id);
                if ($conversation->project_id) {
                    $q->orWhere('project_id', $conversation->project_id);
                }
            })
            ->where('sender_user_id', '!=', $user->id)
            ->get();

            // Find messages not yet read by this user
            $alreadyReadIds = MessageReadReceipt::whereIn('message_id', $messages->pluck('id'))
                ->where('user_id', $user->id)
                ->pluck('message_id')
                ->toArray();

            $unreadMessages = $messages->whereNotIn('id', $alreadyReadIds);
            $now = now();

            DB::transaction(function () use ($unreadMessages, $user, $now) {
                foreach ($unreadMessages as $msg) {
                    MessageReadReceipt::updateOrCreate(
                        [
                            'message_id' => $msg->id,
                            'user_id' => $user->id,
                        ],
                        [
                            'read_at' => $now,
                        ]
                    );
                }

                if ($unreadMessages->isNotEmpty()) {
                    $ids = $unreadMessages->pluck('id');
                    if ($user->role_id == 4) {
                        Message::whereIn('id', $ids)->update(['is_read_by_client' => 1]);
                    } else {
                        Message::whereIn('id', $ids)->update(['is_read_by_staff' => 1]);
                    }
                }
            });

            // Update participant last read
            $latestMessage = $messages->sortByDesc('id')->first();
            if ($latestMessage) {
                ConversationParticipant::updateOrCreate(
                    [
                        'conversation_id' => $conversation->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'last_read_message_id' => $latestMessage->id,
                        'last_read_at' => $now,
                    ]
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'All unread messages marked as read',
                'data' => [
                    'conversation_id' => (int) $conversation->id,
                    'marked_count' => $unreadMessages->count(),
                    'read_at' => $now->toISOString(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/conversations/:conversationId/messages
     * Fetch messages with sent/seen status and read receipt details
     */
    public function getMessages(Request $request, $conversationId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $conversation = Conversation::resolve($conversationId);
            if (!$conversation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Conversation not found'
                ], 404);
            }

            if (!$conversation->canAccess($user)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized to access this conversation'
                ], 403);
            }

            $query = Message::where(function ($q) use ($conversation) {
                $q->where('conversation_id', $conversation->id);
                if ($conversation->project_id) {
                    $q->orWhere('project_id', $conversation->project_id);
                }
            })
            ->with([
                'sender:id,name,email,image,role_id',
                'readReceipts.user:id,name,email,image,role_id'
            ])
            ->orderBy('id', 'asc');

            $perPage = $request->input('per_page');
            if ($perPage && is_numeric($perPage)) {
                $paginated = $query->paginate((int) $perPage);
                $messagesCollection = $paginated->items();
                $totalCount = $paginated->total();
            } else {
                $messagesCollection = $query->get();
                $totalCount = $messagesCollection->count();
            }

            $formatted = [];
            foreach ($messagesCollection as $msg) {
                $isMine = ($msg->sender_user_id == $user->id);

                // Collect read receipts
                $receipts = [];
                $seenByOthersCount = 0;
                $firstSeenAt = null;
                $readByMe = $isMine;

                foreach ($msg->readReceipts as $rc) {
                    if ($rc->user_id == $user->id) {
                        $readByMe = true;
                    }

                    if ($rc->user_id != $msg->sender_user_id) {
                        $seenByOthersCount++;
                        if (!$firstSeenAt || $rc->read_at < $firstSeenAt) {
                            $firstSeenAt = $rc->read_at;
                        }
                    }

                    $receipts[] = [
                        'user_id' => $rc->user_id,
                        'name' => $rc->user->name ?? 'User',
                        'email' => $rc->user->email ?? null,
                        'image' => $rc->user->image ? asset($rc->user->image) : null,
                        'role_id' => $rc->user->role_id ?? null,
                        'read_at' => $rc->read_at ? $rc->read_at->toISOString() : null,
                    ];
                }

                // Determine message status: 'sent' vs 'seen'
                if ($isMine) {
                    $status = ($seenByOthersCount > 0) ? 'seen' : 'sent';
                } else {
                    $status = $readByMe ? 'seen' : 'delivered';
                }

                $attachmentFullUrl = null;
                if ($msg->attachment_url) {
                    $attachmentFullUrl = Str::startsWith($msg->attachment_url, ['http://', 'https://'])
                        ? $msg->attachment_url
                        : asset($msg->attachment_url);
                }

                $formatted[] = [
                    'id' => (int) $msg->id,
                    'conversation_id' => (int) $conversation->id,
                    'project_id' => $msg->project_id ? (int) $msg->project_id : null,
                    'sender_user_id' => (int) $msg->sender_user_id,
                    'sender' => $msg->sender ? [
                        'id' => (int) $msg->sender->id,
                        'name' => $msg->sender->name,
                        'email' => $msg->sender->email,
                        'image' => $msg->sender->image ? asset($msg->sender->image) : null,
                        'role_id' => $msg->sender->role_id,
                    ] : null,
                    'message_text' => $msg->message_text,
                    'attachment_url' => $msg->attachment_url,
                    'attachment_full_url' => $attachmentFullUrl,
                    'attachment_name' => $msg->attachment_name,
                    'message_type' => $msg->message_type,
                    'status' => $status,
                    'is_seen' => ($seenByOthersCount > 0),
                    'is_read_by_me' => $readByMe,
                    'seen_count' => $seenByOthersCount,
                    'first_seen_at' => $firstSeenAt ? $firstSeenAt->toISOString() : null,
                    'read_receipts' => $receipts,
                    'created_at' => $msg->created_at ? $msg->created_at->toISOString() : null,
                    'updated_at' => $msg->updated_at ? $msg->updated_at->toISOString() : null,
                ];
            }

            return response()->json([
                'status' => true,
                'message' => 'Messages fetched successfully',
                'data' => [
                    'conversation' => [
                        'id' => (int) $conversation->id,
                        'title' => $conversation->title,
                        'project_id' => $conversation->project_id ? (int) $conversation->project_id : null,
                        'type' => $conversation->type,
                    ],
                    'messages' => $formatted,
                    'total' => $totalCount,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/conversations/:conversationId/read-receipts
     * Get who has seen messages and when
     */
    public function getReadReceipts(Request $request, $conversationId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $conversation = Conversation::resolve($conversationId);
            if (!$conversation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Conversation not found'
                ], 404);
            }

            if (!$conversation->canAccess($user)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized to access this conversation'
                ], 403);
            }

            // Fetch messages in this conversation
            $messages = Message::where(function ($q) use ($conversation) {
                $q->where('conversation_id', $conversation->id);
                if ($conversation->project_id) {
                    $q->orWhere('project_id', $conversation->project_id);
                }
            })
            ->with([
                'sender:id,name,email,role_id',
                'readReceipts.user:id,name,email,role_id'
            ])
            ->orderBy('id', 'desc')
            ->get();

            // 1. Compile message-level receipts
            $messageReceipts = [];
            foreach ($messages as $msg) {
                $seenBy = [];
                foreach ($msg->readReceipts as $rc) {
                    if ($rc->user_id != $msg->sender_user_id) {
                        $seenBy[] = [
                            'user_id' => (int) $rc->user_id,
                            'name' => $rc->user->name ?? 'User',
                            'email' => $rc->user->email ?? null,
                            'role_id' => $rc->user->role_id ?? null,
                            'read_at' => $rc->read_at ? $rc->read_at->toISOString() : null,
                        ];
                    }
                }

                $messageReceipts[] = [
                    'message_id' => (int) $msg->id,
                    'sender_id' => (int) $msg->sender_user_id,
                    'sender_name' => $msg->sender->name ?? 'Unknown',
                    'message_text' => Str::limit($msg->message_text, 60),
                    'attachment_name' => $msg->attachment_name,
                    'sent_at' => $msg->created_at ? $msg->created_at->toISOString() : null,
                    'seen_count' => count($seenBy),
                    'is_seen' => count($seenBy) > 0,
                    'seen_by' => $seenBy,
                ];
            }

            // 2. Compile participant-level last read summary
            $participantIds = collect();

            // From conversation_participants
            $participants = ConversationParticipant::where('conversation_id', $conversation->id)
                ->with('user:id,name,email,role_id')
                ->get();

            foreach ($participants as $p) {
                $participantIds->push($p->user_id);
            }

            // If project conversation, include client & assigned staff
            if ($conversation->project) {
                $proj = $conversation->project;
                if ($proj->client_id) {
                    $participantIds->push($proj->client_id);
                }
                if ($proj->company && $proj->company->client_user_id) {
                    $participantIds->push($proj->company->client_user_id);
                }
                $staffIds = $proj->assigned_staff_ids ?? [];
                if (is_string($staffIds)) {
                    $staffIds = json_decode($staffIds, true) ?: [];
                }
                foreach ($staffIds as $sId) {
                    $participantIds->push((int) $sId);
                }
            }

            // Include users who sent messages
            foreach ($messages as $msg) {
                if ($msg->sender_user_id) {
                    $participantIds->push($msg->sender_user_id);
                }
            }

            $participantIds = $participantIds->unique()->filter()->values();
            $participantUsers = User::whereIn('id', $participantIds)->get()->keyBy('id');
            $participantMap = $participants->keyBy('user_id');

            $participantsSummary = [];
            $totalMessagesCount = $messages->count();

            foreach ($participantIds as $pId) {
                $u = $participantUsers->get($pId);
                if (!$u) {
                    continue;
                }

                $pRecord = $participantMap->get($pId);

                // Find highest read message id from receipts or participant table
                $lastReadFromReceipts = MessageReadReceipt::whereIn('message_id', $messages->pluck('id'))
                    ->where('user_id', $pId)
                    ->orderBy('message_id', 'desc')
                    ->first();

                $lastReadMessageId = $pRecord->last_read_message_id ?? ($lastReadFromReceipts->message_id ?? null);
                $lastReadAt = $pRecord->last_read_at ?? ($lastReadFromReceipts->read_at ?? null);

                // Calculate unread count for this user
                $unreadCount = 0;
                if ($totalMessagesCount > 0) {
                    if ($lastReadMessageId) {
                        $unreadCount = $messages->where('id', '>', $lastReadMessageId)
                            ->where('sender_user_id', '!=', $pId)
                            ->count();
                    } else {
                        $unreadCount = $messages->where('sender_user_id', '!=', $pId)->count();
                    }
                }

                $roleName = match((int) $u->role_id) {
                    1 => 'Super Admin',
                    2 => 'Client Admin',
                    3 => 'Consultant',
                    4 => 'Client',
                    default => 'Staff',
                };

                $participantsSummary[] = [
                    'user_id' => (int) $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => $roleName,
                    'last_read_message_id' => $lastReadMessageId ? (int) $lastReadMessageId : null,
                    'last_read_at' => $lastReadAt ? $lastReadAt->toISOString() : null,
                    'unread_messages_count' => $unreadCount,
                ];
            }

            return response()->json([
                'status' => true,
                'message' => 'Read receipts fetched successfully',
                'data' => [
                    'conversation_id' => (int) $conversation->id,
                    'title' => $conversation->title,
                    'total_messages' => $totalMessagesCount,
                    'participants_summary' => $participantsSummary,
                    'message_receipts' => $messageReceipts,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
