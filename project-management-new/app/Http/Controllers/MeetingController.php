<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Permission;
use App\Models\Project;
use App\Models\User;
use App\Services\RealtimeNotificationService;
use App\Services\TenantManager;
use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MeetingController extends Controller
{
    private function getUserPermission(): ?Permission
    {
        $authUser = Auth::user();
        return Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();
    }

    private function canManageCalendar(?Permission $permission): bool
    {
        $authUser = Auth::user();
        if ($authUser->is_admin === 'ADM' || $authUser->is_admin === 'COM') return true;
        return $permission && ($permission->meeting_calendar_manage == 2 || $permission->meeting_add == 2);
    }

    private function canViewMinutes(?Permission $permission): bool
    {
        $authUser = Auth::user();
        if ($authUser->is_admin === 'ADM' || $authUser->is_admin === 'COM') return true;
        return $permission && (
            $permission->meeting_minutes_view == 2 ||
            $permission->meeting_minutes_manage == 2 ||
            $permission->all_meeting_view == 2 ||
            $permission->project_full_info_view == 2 ||
            ($authUser->is_admin === 'CLI' && $permission->client_view_meetings == 2)
        );
    }

    private function canManageMinutes(?Permission $permission, ?Meeting $meeting = null): bool
    {
        $authUser = Auth::user();
        if ($authUser->is_admin === 'ADM' || $authUser->is_admin === 'COM') return true;
        if ($authUser->is_admin === 'CLI') return false;
        if ($permission && ($permission->meeting_minutes_manage == 2 || $permission->meeting_edit == 2)) {
            return true;
        }
        return $meeting && (int)$meeting->auth_id === (int)$authUser->id && $this->canManageCalendar($permission);
    }

    /**
     * Resolve exact attendees & email recipients for a scheduled/updated meeting:
     * - Always includes Admin(s), the Creator (who scheduled it), and manually selected Participants (multiple employees/clients).
     * - If linked to a Project:
     *     * Client Discussion -> auto-includes that particular Project's Client!
     *     * Employee-to-Employee Discussion -> auto-includes all currently assigned Employees of that Project!
     * - If Lead Meeting -> also emails external lead client_email if provided.
     */
    private function resolveMeetingRecipients(Meeting $meeting, array $manualUserIds = []): array
    {
        $manualUserIds = array_values(array_unique(array_filter(array_map('intval', $manualUserIds))));
        $adminIds = User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->all();
        $creatorId = (int)($meeting->auth_id ?: Auth::id());

        $projectAutoIds = [];
        $project = null;
        if ($meeting->project_id) {
            $project = Project::with(['client', 'members'])->find($meeting->project_id);
            if ($project) {
                if ($meeting->discussion_type === 'client_discussion') {
                    if ($project->client_id) {
                        $projectAutoIds[] = (int)$project->client_id;
                    }
                } elseif ($meeting->discussion_type === 'employee_discussion') {
                    $projectAutoIds = $project->members->pluck('id')->map(fn($id) => (int)$id)->all();
                } else {
                    $projectAutoIds = $project->members->pluck('id')->map(fn($id) => (int)$id)->all();
                    if ($meeting->visible_to_client && $project->client_id) {
                        $projectAutoIds[] = (int)$project->client_id;
                    }
                }
            }
        }

        // Attendees synced on the meeting record: manually selected + auto-linked project client / assigned employees
        $attendeeIds = array_values(array_unique(array_filter(array_merge($manualUserIds, $projectAutoIds))));

        // Email & notification user recipients: ALWAYS Admin(s) + Creator + Attendees
        $allRecipientUserIds = array_values(array_unique(array_filter(array_merge(
            $adminIds,
            [$creatorId],
            $attendeeIds
        ))));

        return [
            'project'               => $project,
            'attendee_ids'          => $attendeeIds,
            'recipient_user_ids'    => $allRecipientUserIds,
            'external_client_email' => trim((string)($meeting->lead_client_email ?? '')) ?: null,
        ];
    }

    /**
     * Dispatch branded meeting invitation emails to all resolved recipients (deduplicated by email).
     */
    private function dispatchMeetingEmails(Meeting $meeting, array $resolved, bool $isUpdate = false): array
    {
        $meeting->loadMissing(['attendees', 'project', 'auth']);
        $users = !empty($resolved['recipient_user_ids'])
            ? User::whereIn('id', $resolved['recipient_user_ids'])->get()
            : collect();

        $dateFormatted = $meeting->event_date ? Carbon::parse($meeting->event_date)->format('d M Y') : '-';
        $timeFormatted = ($meeting->start_time ? Carbon::parse($meeting->start_time)->format('h:i A') : '')
            . ($meeting->end_time ? ' - ' . Carbon::parse($meeting->end_time)->format('h:i A') : '');
        $participantsList = $meeting->attendees->pluck('name')->implode(', ');
        $subject = ($isUpdate ? 'Meeting Updated: ' : 'Meeting Scheduled: ')
            . $meeting->title
            . ($meeting->project ? ' [' . $meeting->project->project_name . ']' : '');

        $sentEmails = [];
        $seenLower = [];

        $sendOne = function (string $email, string $recipientName) use ($meeting, $dateFormatted, $timeFormatted, $participantsList, $subject, $isUpdate, &$sentEmails, &$seenLower) {
            $cleanEmail = trim($email);
            if ($cleanEmail === '' || !filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
                return;
            }
            $lower = strtolower($cleanEmail);
            if (isset($seenLower[$lower])) {
                return;
            }
            $seenLower[$lower] = true;

            $emailData = [
                'name'                => $recipientName ?: 'Team Member',
                'date'                => $dateFormatted,
                'time'                => $timeFormatted,
                'title'               => $meeting->title,
                'projectName'         => $meeting->project->project_name ?? null,
                'discussionTypeLabel' => $meeting->discussion_type_label,
                'location'            => $meeting->location,
                'description'         => $meeting->description,
                'scheduledBy'         => $meeting->auth->name ?? (Auth::user()->name ?? 'ACT T CONNECT'),
                'participantsList'    => $participantsList ?: 'Scheduled Team',
                'isUpdate'            => $isUpdate,
            ];

            try {
                $fromAddr = config('mail.from.address') ?: config('mail.mailers.smtp.username');
                $fromName = config('mail.from.name') ?: 'ACT T CONNECT';
                Mail::send('Mail.link', $emailData, function ($message) use ($cleanEmail, $subject, $fromAddr, $fromName) {
                    if ($fromAddr) {
                        $message->from($fromAddr, $fromName);
                    }
                    $message->to($cleanEmail);
                    $message->subject($subject);
                });
                $sentEmails[] = $cleanEmail;
            } catch (\Throwable $e) {
                Log::error('Meeting schedule email failed', [
                    'meeting_id' => $meeting->id,
                    'recipient'  => $cleanEmail,
                    'error'      => $e->getMessage(),
                ]);
            }
        };

        foreach ($users as $u) {
            if (!empty($u->email)) {
                $sendOne($u->email, $u->name ?? 'User');
            }
        }

        if (!empty($resolved['external_client_email'])) {
            $sendOne($resolved['external_client_email'], 'Client');
        }

        return $sentEmails;
    }

    private function sendScheduleNotifications(Meeting $meeting, array $recipientUserIds, bool $isUpdate = false): void
    {
        $authUser = Auth::user();
        $now = now();
        $dateStr = $meeting->event_date ? Carbon::parse($meeting->event_date)->format('d M Y') : '';
        $timeStr = ($meeting->start_time ? Carbon::parse($meeting->start_time)->format('h:i A') : '')
            . ($meeting->end_time ? ' - ' . Carbon::parse($meeting->end_time)->format('h:i A') : '');
        $sourceUrl = $meeting->project_id
            ? '/projects/' . $meeting->project_id . '/workspace#meetings'
            : '/meetings/create';

        $rows = [];
        foreach (array_unique(array_map('intval', $recipientUserIds)) as $uid) {
            if ($uid <= 0 || $uid === (int)$authUser->id) {
                continue;
            }
            $rows[] = [
                'auth_id'     => $authUser->id,
                'receiver_id' => $uid,
                'company_id'  => $meeting->company_id ?? $authUser->company_id,
                'title'       => ($isUpdate ? '📅 Meeting Updated: ' : '📅 Meeting Scheduled: ') . $meeting->title,
                'message'     => "Scheduled by {$authUser->name} on {$dateStr} ({$timeStr})" . ($meeting->location ? " • {$meeting->location}" : ''),
                'type'        => 'meeting_scheduled',
                'source'      => $sourceUrl,
                'is_read'     => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        if (!empty($rows)) {
            try {
                DB::table('notifications')->insert($rows);
            } catch (\Throwable $e) {
            }
            $pushIds = array_column($rows, 'receiver_id');
            RealtimeNotificationService::pushToUsers(
                $pushIds,
                ($isUpdate ? '📅 Meeting Updated: ' : '📅 Meeting Scheduled: ') . $meeting->title,
                "Scheduled by {$authUser->name} on {$dateStr} ({$timeStr})" . ($meeting->location ? " • {$meeting->location}" : ''),
                'meeting_scheduled',
                $sourceUrl
            );
        }
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->is_admin === 'ADM';
        $permission = $this->getUserPermission();
        $canViewMom = $this->canViewMinutes($permission);
        $canManageMom = $this->canManageMinutes($permission);

        if ($request->ajax()) {
            $meetingsQuery = Meeting::with(['lead', 'project', 'attendees', 'minutesAuthor'])->select('meetings.*');

            $activeCompanyId = TenantManager::getActiveCompanyId();
            $isGlobal = TenantManager::isGlobalView();

            if ($isAdmin) {
                if ($activeCompanyId) {
                    $meetingsQuery->where('company_id', $activeCompanyId);
                } elseif (!$isGlobal) {
                    $meetingsQuery->where('company_id', 102);
                }
            } elseif ($authUser->is_admin === 'COM') {
                $meetingsQuery->where('company_id', $authUser->id);
            } else {
                if ($permission && $permission->all_meeting_view == 2) {
                    $meetingsQuery->where('company_id', $authUser->company_id ?: 102);
                } elseif ($permission && ($permission->meeting_show == 2 || $permission->meeting_calendar_manage == 2)) {
                    $meetingsQuery->where('company_id', $authUser->company_id ?: 102)
                        ->where(function ($q) use ($authUser) {
                            $q->where('auth_id', $authUser->id)
                              ->orWhereHas('attendees', function ($q2) use ($authUser) {
                                  $q2->where('user_id', $authUser->id);
                              });
                        });
                } else {
                    $meetingsQuery->whereRaw('0 = 1');
                }
            }

            $meetings = $meetingsQuery->orderByDesc('event_date')->orderByDesc('id')->get();

            return DataTables::of($meetings)
                ->addIndexColumn()
                ->addColumn('action', function ($meeting) use ($permission, $authUser, $isAdmin, $canViewMom, $canManageMom) {
                    $statuses = ['pending', 'completed', 'on_hold', 'cancel'];

                    $statusBtn = '';
                    if ($isAdmin || ($permission && $permission->meeting_status_change == 2) || (int)$meeting->auth_id === (int)$authUser->id) {
                        $statusBtn = '<div class="btn-group me-1">
                            <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Change Status">
                                <i class="ri-exchange-line"></i>
                            </button>
                            <ul class="dropdown-menu">';
                        foreach ($statuses as $status) {
                            $statusBtn .= '<li>
                                <a href="javascript:void(0);" class="dropdown-item change-status"
                                   data-id="' . $meeting->id . '"
                                   data-status="' . $status . '">'
                                . ucfirst(str_replace('_', ' ', $status)) .
                                '</a>
                            </li>';
                        }
                        $statusBtn .= '</ul></div>';
                    }

                    $momBtn = '';
                    $canEditThisMom = $canManageMom || ((int)$meeting->auth_id === (int)$authUser->id && $this->canManageCalendar($permission));
                    if ($canViewMom || $canEditThisMom) {
                        $hasMom = !empty($meeting->meeting_minutes);
                        $momClass = $hasMom ? 'btn-success' : 'btn-outline-primary';
                        $momLabel = $hasMom ? 'MOM ✓' : 'MOM';
                        $momBtn = '<button type="button" class="btn btn-sm ' . $momClass . ' me-1 open-mom-btn" data-id="' . $meeting->id . '" data-can-edit="' . ($canEditThisMom ? 1 : 0) . '" title="Meeting Moments (Minutes)">
                            <i class="ri-file-text-line"></i> ' . $momLabel . '
                        </button>';
                    }

                    $deleteForm = '';
                    if ($isAdmin || ($permission && $permission->meeting_delete == 2)) {
                        $deleteForm = '
                            <form id="delete-form-' . $meeting->id . '" action="' . route('meetings.destroy', $meeting->id) . '" method="POST" style="display:inline-block;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="button" class="btn btn-sm btn-danger sa-warning" data-id="' . $meeting->id . '" title="Delete">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>';
                    }

                    return $statusBtn . $momBtn . $deleteForm;
                })
                ->addColumn('project_name', function ($meeting) {
                    if (!$meeting->project) return '<span class="text-muted">-</span>';
                    $url = route('projects.workspace', $meeting->project->id) . '#meetings';
                    return '<a href="' . $url . '" class="fw-semibold text-primary text-decoration-none">' . e($meeting->project->project_name) . '</a>';
                })
                ->addColumn('discussion_badge', function ($meeting) {
                    $label = match ($meeting->discussion_type) {
                        'client_discussion'   => '🤝 Client Discussion',
                        'employee_discussion' => '👥 Employee Discussion',
                        default               => 'General',
                    };
                    return '<span class="badge ' . $meeting->discussion_badge_class . '">' . $label . '</span>';
                })
                ->addColumn('lead', fn($meeting) => $meeting->lead?->name ?? '-')
                ->addColumn('attendees', fn($meeting) => $meeting->attendees->pluck('name')->implode(', ') ?: '-')
                ->addColumn('status', function ($meeting) {
                    $st = strtolower($meeting->meeting_status ?? 'pending');
                    $cls = $st === 'completed' ? 'bg-success' : ($st === 'cancel' ? 'bg-danger' : ($st === 'on_hold' ? 'bg-secondary' : 'bg-warning text-dark'));
                    return '<span class="badge ' . $cls . '">' . ucfirst(str_replace('_', ' ', $st)) . '</span>';
                })
                ->addColumn('category_type', function ($meeting) {
                    $typeLabel = strtoupper(str_replace('_', ' ', $meeting->category_type));
                    $colorMap = [
                        'event'           => 'bg-info-subtle text-info',
                        'meeting'         => 'bg-success-subtle text-success',
                        'project_meeting' => 'bg-primary-subtle text-primary',
                        'lead_meeting'    => 'bg-warning-subtle text-warning',
                    ];
                    $color = $colorMap[$meeting->category_type] ?? 'bg-secondary-subtle text-secondary';
                    return '<span class="badge ' . $color . '">' . $typeLabel . '</span>';
                })
                ->addColumn('type', function ($meeting) {
                    if (!$meeting->type) return '-';
                    $labelMap = [
                        'success' => 'Green',
                        'primary' => 'Purple',
                        'info'    => 'Blue',
                        'dark'    => 'Dark',
                        'warning' => 'Yellow',
                    ];
                    $bootstrapColor = $meeting->type;
                    $label = $labelMap[$bootstrapColor] ?? ucfirst($bootstrapColor);
                    $colorClass = 'bg-' . $bootstrapColor . '-subtle text-' . $bootstrapColor;
                    return '<span class="badge ' . $colorClass . '">' . $label . '</span>';
                })
                ->addColumn('event_date', fn($meeting) => Carbon::parse($meeting->event_date)->format('d-m-Y'))
                ->addColumn('start_time', fn($meeting) => Carbon::parse($meeting->start_time)->format('h:i A'))
                ->addColumn('end_time', fn($meeting) => Carbon::parse($meeting->end_time)->format('h:i A'))
                ->rawColumns(['category_type', 'type', 'project_name', 'discussion_badge', 'status', 'action'])
                ->make(true);
        }

        // Auto-mark meeting notifications as read when opening Meetings List
        try {
            DB::table('notifications')
                ->where('receiver_id', $authUser->id)
                ->where('is_read', 0)
                ->whereIn('type', ['meeting_scheduled', 'meeting_reminder', 'meeting_mom'])
                ->update(['is_read' => 1, 'updated_at' => now()]);
        } catch (\Throwable $e) {
        }

        return view('Meeting.index', [
            'canManageCalendar' => $this->canManageCalendar($permission),
            'canViewMinutes'    => $canViewMom,
            'canManageMinutes'  => $canManageMom,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();
        $meeting = Meeting::findOrFail($id);

        $allowed = $authUser->is_admin === 'ADM'
            || ($permission && $permission->meeting_status_change == 2)
            || ((int)$meeting->auth_id === (int)$authUser->id && $this->canManageCalendar($permission));

        if (!$allowed) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $meeting->meeting_status = $request->status;
        $meeting->save();

        $activityCompanyId = $meeting->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'company_id'  => $activityCompanyId,
            'auth_id'     => Auth::id(),
            'table_name'  => 'meetings',
            'table_id'    => $meeting->id,
            'operation'   => 'update',
            'description' => 'Changed meeting status to ' . $request->status . ' for: ' . $meeting->title,
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Meeting status updated successfully.',
            'prompt_mom'   => strtolower((string)$request->status) === 'completed' && empty($meeting->meeting_minutes),
            'meeting_id'   => $meeting->id,
        ]);
    }

    public function create(Request $request)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();

        $allowed = $this->canManageCalendar($permission)
            || ($permission && ($permission->meeting_show == 2 || $permission->all_meeting_view == 2));

        if (!$allowed) {
            abort(403, 'Unauthorized access');
        }

        // Auto-mark meeting schedule/reminder notifications as read when opening Calendar
        try {
            DB::table('notifications')
                ->where('receiver_id', $authUser->id)
                ->where('is_read', 0)
                ->whereIn('type', ['meeting_scheduled', 'meeting_reminder', 'meeting_mom'])
                ->update(['is_read' => 1, 'updated_at' => now()]);
        } catch (\Throwable $e) {
        }

        return view('Meeting.calendar', [
            'canManageCalendar'  => $this->canManageCalendar($permission),
            'canViewMinutes'     => $this->canViewMinutes($permission),
            'canManageMinutes'   => $this->canManageMinutes($permission),
            'preselectProject'   => (int)$request->query('project_id', 0),
            'accessibleProjects' => $this->getAccessibleProjectsForUser($authUser, $permission),
        ]);
    }

    public function edit($id)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();
        $meeting = Meeting::with(['attendees', 'project'])->findOrFail($id);

        $allowed = $authUser->is_admin === 'ADM'
            || ($permission && $permission->meeting_edit == 2)
            || ((int)$meeting->auth_id === (int)$authUser->id && $this->canManageCalendar($permission));

        if (!$allowed) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        return response()->json($meeting);
    }

    public function show($id)
    {
        $meeting = Meeting::with(['attendees', 'project', 'lead', 'minutesAuthor'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $meeting]);
    }

    public function store(Request $request)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();

        if (!$this->canManageCalendar($permission)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $request->validate([
            'title'            => 'required|string|max:255',
            'category_type'    => 'required|in:event,meeting,project_meeting,lead_meeting',
            'discussion_type'  => 'nullable|in:client_discussion,employee_discussion,general',
            'type'             => 'nullable|string',
            'event_date'       => 'required|date',
            'start_time'       => 'required',
            'end_time'         => 'required',
            'reminder_minutes' => 'nullable|integer|min:5|max:2880',
            'location'         => 'nullable|string',
            'description'      => 'nullable|string',
            'users'            => 'nullable|array',
            'status'           => 'nullable|string|max:50',
            'project_id'       => 'nullable|exists:projects,id',
            'visible_to_client'=> 'nullable|boolean',
            'lead_id'          => $request->category_type === 'lead_meeting' ? 'required|exists:leads,id' : 'nullable',
            'client_email'     => $request->category_type === 'lead_meeting' ? 'required|email|max:255' : 'nullable|email|max:255',
        ]);

        $discussionType = $request->input('discussion_type');
        if (!$discussionType) {
            $discussionType = $request->category_type === 'event' ? 'general' : 'employee_discussion';
        }

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $meeting = Meeting::create([
            'title'             => $request->title,
            'category_type'     => $request->category_type,
            'discussion_type'   => $discussionType,
            'type'              => $request->type ?: 'primary',
            'event_date'        => $request->event_date,
            'start_time'        => $request->start_time,
            'end_time'          => $request->end_time,
            'reminder_minutes'  => (int)($request->reminder_minutes ?? 15),
            'location'          => $request->location,
            'description'       => $request->description,
            'auth_id'           => Auth::id(),
            'company_id'        => $targetCompanyId,
            'meeting_status'    => $request->status ?: 'pending',
            'lead_id'           => $request->lead_id ?: null,
            'project_id'        => $request->project_id ?: null,
            'lead_client_email' => $request->client_email ?: null,
            'visible_to_client' => $request->boolean('visible_to_client', $discussionType === 'client_discussion'),
        ]);

        Activity::create([
            'company_id'  => $targetCompanyId,
            'auth_id'     => Auth::id(),
            'table_name'  => 'meetings',
            'table_id'    => $meeting->id,
            'operation'   => 'create',
            'description' => 'Scheduled meeting: ' . $meeting->title,
        ]);

        $manualIds = $request->filled('users') ? array_values(array_unique(array_map('intval', (array)$request->users))) : [];
        $resolved = $this->resolveMeetingRecipients($meeting, $manualIds);

        if (in_array($request->category_type, ['meeting', 'project_meeting', 'lead_meeting'], true)) {
            $meeting->attendees()->sync($resolved['attendee_ids']);
        } elseif (!empty($resolved['attendee_ids'])) {
            $meeting->attendees()->sync($resolved['attendee_ids']);
        }

        // Notify Admin(s), Project Client / Assigned Project Employees & Selected Participants
        $this->sendScheduleNotifications($meeting, $resolved['recipient_user_ids'], false);

        // Send Emails to Admin(s), Creator, Project Client (if Client Discussion) OR Assigned Project Employees (if Employee Discussion) + Selected Participants
        $emailedTo = $this->dispatchMeetingEmails($meeting, $resolved, false);

        return response()->json([
            'success'    => true,
            'data'       => $meeting->load(['attendees', 'project']),
            'emailed_to' => $emailedTo,
            'message'    => 'Meeting scheduled! Notifications & emails dispatched (' . count($emailedTo) . ' email(s)).',
        ]);
    }

    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();
        $meeting = Meeting::findOrFail($id);

        $allowed = $authUser->is_admin === 'ADM'
            || ($permission && $permission->meeting_edit == 2)
            || ((int)$meeting->auth_id === (int)$authUser->id && $this->canManageCalendar($permission));

        if (!$allowed) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $request->validate([
            'title'            => 'required|string|max:255',
            'category_type'    => 'required|in:event,meeting,project_meeting,lead_meeting',
            'discussion_type'  => 'nullable|in:client_discussion,employee_discussion,general',
            'type'             => 'nullable|string',
            'event_date'       => 'required|date',
            'start_time'       => 'required',
            'end_time'         => 'required',
            'reminder_minutes' => 'nullable|integer|min:5|max:2880',
            'location'         => 'nullable|string',
            'description'      => 'nullable|string',
            'users'            => 'nullable|array',
            'status'           => 'nullable|string|max:50',
            'project_id'       => 'nullable|exists:projects,id',
            'visible_to_client'=> 'nullable|boolean',
            'lead_id'          => $request->category_type === 'lead_meeting' ? 'required|exists:leads,id' : 'nullable',
            'client_email'     => $request->category_type === 'lead_meeting' ? 'required|email|max:255' : 'nullable|email|max:255',
        ]);

        // If rescheduled, reset reminder_sent_at so new pre-meeting reminder fires cleanly
        $rescheduled = ($meeting->event_date != $request->event_date || $meeting->start_time != $request->start_time);

        $discussionType = $request->input('discussion_type', $meeting->discussion_type ?: 'employee_discussion');

        $meeting->update([
            'title'             => $request->title,
            'category_type'     => $request->category_type,
            'discussion_type'   => $discussionType,
            'type'              => $request->type ?: $meeting->type,
            'event_date'        => $request->event_date,
            'start_time'        => $request->start_time,
            'end_time'          => $request->end_time,
            'reminder_minutes'  => (int)($request->reminder_minutes ?? $meeting->reminder_minutes ?? 15),
            'reminder_sent_at'  => $rescheduled ? null : $meeting->reminder_sent_at,
            'location'          => $request->location,
            'description'       => $request->description,
            'meeting_status'    => $request->status ?: $meeting->meeting_status,
            'lead_id'           => $request->lead_id ?: null,
            'project_id'        => $request->project_id ?: null,
            'lead_client_email' => $request->client_email ?: null,
            'visible_to_client' => $request->boolean('visible_to_client', $meeting->visible_to_client),
        ]);

        $activityCompanyId = $meeting->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'company_id'  => $activityCompanyId,
            'auth_id'     => Auth::id(),
            'table_name'  => 'meetings',
            'table_id'    => $meeting->id,
            'operation'   => 'update',
            'description' => 'Updated meeting: ' . $meeting->title,
        ]);

        $manualIds = $request->filled('users') ? array_values(array_unique(array_map('intval', (array)$request->users))) : [];
        $resolved = $this->resolveMeetingRecipients($meeting, $manualIds);

        if (in_array($request->category_type, ['meeting', 'project_meeting', 'lead_meeting'], true)) {
            $meeting->attendees()->sync($resolved['attendee_ids']);
        } else {
            $meeting->attendees()->detach();
        }

        $emailedTo = [];
        if ($rescheduled) {
            $this->sendScheduleNotifications($meeting, $resolved['recipient_user_ids'], true);
            $emailedTo = $this->dispatchMeetingEmails($meeting, $resolved, true);
        }

        return response()->json([
            'success'    => true,
            'data'       => $meeting->load(['attendees', 'project']),
            'emailed_to' => $emailedTo,
        ]);
    }

    /**
     * Fetch Meeting Moments / Minutes (MOM) JSON for modal display/editing.
     */
    public function getMinutes(Meeting $meeting)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();
        $meeting->load(['project', 'attendees', 'minutesAuthor']);

        $isParticipant = (int)$meeting->auth_id === (int)$authUser->id
            || $meeting->attendees->contains('id', $authUser->id);

        if ($authUser->is_admin === 'CLI') {
            $canCliSee = $permission && $permission->client_view_meetings == 2
                && $meeting->project && (int)$meeting->project->client_id === (int)$authUser->id
                && ($meeting->visible_to_client || $meeting->discussion_type === 'client_discussion');
            if (!$canCliSee) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } elseif (!$this->canViewMinutes($permission) && !$isParticipant) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to view meeting moments.'], 403);
        }

        return response()->json([
            'success' => true,
            'can_edit' => $this->canManageMinutes($permission, $meeting),
            'meeting' => [
                'id'                      => $meeting->id,
                'title'                   => $meeting->title,
                'project_id'              => $meeting->project_id,
                'project_name'            => $meeting->project->project_name ?? null,
                'event_date'              => $meeting->event_date ? Carbon::parse($meeting->event_date)->format('d M Y') : '-',
                'time_range'              => ($meeting->start_time ? Carbon::parse($meeting->start_time)->format('h:i A') : '') . ' - ' . ($meeting->end_time ? Carbon::parse($meeting->end_time)->format('h:i A') : ''),
                'status'                  => $meeting->meeting_status ?? 'pending',
                'discussion_type'         => $meeting->discussion_type ?? 'general',
                'discussion_type_label'   => $meeting->discussion_type_label,
                'attendees'               => $meeting->attendees->pluck('name')->implode(', '),
                'meeting_minutes'         => $meeting->meeting_minutes ?? '',
                'action_items'            => $meeting->action_items ?? '',
                'visible_to_client'       => (bool)$meeting->visible_to_client,
                'minutes_attachment_url'  => $meeting->minutes_attachment ? asset($meeting->minutes_attachment) : null,
                'minutes_attachment_name' => $meeting->minutes_attachment_name,
                'minutes_updated_by'      => $meeting->minutesAuthor->name ?? null,
                'minutes_updated_at'      => $meeting->minutes_updated_at ? $meeting->minutes_updated_at->format('d M Y, h:i A') : null,
            ],
        ]);
    }

    /**
     * Save or Update Meeting Moments / Minutes (MOM) after or during completion.
     */
    public function saveMinutes(Request $request, Meeting $meeting)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();

        if (!$this->canManageMinutes($permission, $meeting)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'You do not have permission to manage meeting moments.'], 403);
            }
            abort(403, 'You do not have permission to manage meeting moments.');
        }

        $data = $request->validate([
            'discussion_type'   => 'nullable|in:client_discussion,employee_discussion,general',
            'project_id'        => 'nullable|exists:projects,id',
            'meeting_minutes'   => 'required|string|max:10000',
            'action_items'      => 'nullable|string|max:5000',
            'visible_to_client' => 'nullable|boolean',
            'mark_completed'    => 'nullable|boolean',
            'attachment'        => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,txt,xls,xlsx,zip|max:20480',
        ]);

        $attachPath = $meeting->minutes_attachment;
        $attachName = $meeting->minutes_attachment_name;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachName = $file->getClientOriginalName();
            $dir = public_path('uploads/meeting_minutes');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $safe = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $attachName);
            $file->move($dir, $safe);
            $attachPath = 'uploads/meeting_minutes/' . $safe;
        }

        $meeting->discussion_type         = $data['discussion_type'] ?? $meeting->discussion_type;
        if ($request->filled('project_id')) {
            $meeting->project_id = (int)$data['project_id'];
        }
        $meeting->meeting_minutes         = trim($data['meeting_minutes']);
        $meeting->action_items            = trim((string)($data['action_items'] ?? '')) ?: null;
        $meeting->minutes_attachment      = $attachPath;
        $meeting->minutes_attachment_name = $attachName;
        $meeting->minutes_updated_by      = $authUser->id;
        $meeting->minutes_updated_at      = now();
        $meeting->visible_to_client       = $request->boolean('visible_to_client', $meeting->visible_to_client);

        if ($request->boolean('mark_completed', true)) {
            $meeting->meeting_status = 'completed';
        }
        $meeting->save();

        $activityCompanyId = $meeting->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'company_id'  => $activityCompanyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'meetings',
            'table_id'    => $meeting->id,
            'operation'   => 'update',
            'description' => 'Saved Meeting Moments (MOM) for: ' . $meeting->title,
        ]);

        // Notify attendees that MOM has been recorded
        $attendeeIds = $meeting->attendees()->pluck('users.id')->map(fn($id) => (int)$id)->all();
        $sourceUrl = $meeting->project_id ? '/projects/' . $meeting->project_id . '/workspace#meetings' : '/meetings';
        $notifRows = [];
        foreach (array_unique($attendeeIds) as $uid) {
            if ($uid === (int)$authUser->id) continue;
            $notifRows[] = [
                'auth_id'     => $authUser->id,
                'receiver_id' => $uid,
                'company_id'  => $activityCompanyId,
                'title'       => '📝 Meeting Moments Added: ' . $meeting->title,
                'message'     => mb_strimwidth($meeting->meeting_minutes, 0, 110, '...'),
                'type'        => 'meeting_mom',
                'source'      => $sourceUrl,
                'is_read'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
        if (!empty($notifRows)) {
            try {
                DB::table('notifications')->insert($notifRows);
            } catch (\Throwable $e) {
            }
            RealtimeNotificationService::pushToUsers(
                array_column($notifRows, 'receiver_id'),
                '📝 Meeting Moments Added: ' . $meeting->title,
                mb_strimwidth($meeting->meeting_minutes, 0, 110, '...'),
                'meeting_mom',
                $sourceUrl
            );
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Meeting Moments (MOM) saved successfully!',
            ]);
        }

        return back()->with('success', 'Meeting Moments (MOM) saved successfully!')->with('active_tab', 'meetings');
    }

    public function fetchUsersList()
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();

        if (!($authUser->is_admin === 'ADM' || $authUser->is_admin === 'COM' || ($permission && ($permission->meeting_show == 2 || $permission->meeting_calendar_manage == 2 || $permission->meeting_add == 2)))) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $users = User::whereIn('is_admin', ['EMP', 'CLI', 'ADM']);

        if ($authUser->is_admin === 'ADM') {
            if ($activeCompanyId) {
                $users->where(function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            }
        } elseif ($authUser->is_admin === 'COM') {
            $users->where('company_id', $authUser->id);
        } else {
            $companyId = $authUser->company_id ?: 102;
            $users->where(function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
                if ($companyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        $grouped = $users->orderBy('name')->get()->groupBy('is_admin');

        $labelMap = [
            'EMP' => 'Employees',
            'CLI' => 'Clients',
            'ADM' => 'Admins',
        ];

        $groups = $grouped->map(function ($group, $roleType) use ($labelMap) {
            return [
                'label' => $labelMap[$roleType] ?? $roleType,
                'users' => $group->map(fn($u) => [
                    'id'   => $u->id,
                    'name' => $u->name,
                ])->values(),
            ];
        })->values();

        return response()->json($groups);
    }

    private function getAccessibleProjectsForUser(User $authUser, ?Permission $permission)
    {
        $isAdmin = $authUser->is_admin === 'ADM';
        $isCompany = $authUser->is_admin === 'COM';
        $hasAllView = $isAdmin || $isCompany || ($permission && ($permission->all_project_view == 2 || $permission->all_company_view == 2));

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Project::select('id', 'project_name', 'project_type', 'project_category', 'client_id')
            ->with(['client:id,name,email', 'members:id,name,email']);

        if ($isAdmin) {
            if ($activeCompanyId) {
                $query->where(function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            }
        } elseif ($isCompany) {
            $query->where('company_id', $authUser->id);
        } else {
            $companyId = $authUser->company_id ?: 102;
            $query->where(function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
                if ($companyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
            if (!$hasAllView) {
                $uid = (int)$authUser->id;
                if ($authUser->is_admin === 'CLI') {
                    $query->where('client_id', $uid);
                } else {
                    $query->where(function ($q) use ($uid) {
                        $q->where('auth_id', $uid)
                          ->orWhereHas('members', fn($m) => $m->where('users.id', $uid));
                    });
                }
            }
        }

        return $query->orderBy('project_name')->get();
    }

    public function fetchProjectList()
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission();

        return response()->json($this->getAccessibleProjectsForUser($authUser, $permission));
    }

    public function fetchLeadList()
    {
        $user = Auth::user();
        $permission = $this->getUserPermission();

        if (!($user->is_admin === 'ADM' || $user->is_admin === 'COM' || ($permission && ($permission->meeting_show == 2 || $permission->meeting_calendar_manage == 2 || $permission->meeting_add == 2)))) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $leads = Lead::select('id', 'name', 'company_name');
        if ($user->is_admin === 'ADM') {
            if ($activeCompanyId) {
                $leads->where('company_id', $activeCompanyId);
            }
            $leads = $leads->get();
        } elseif ($user->is_admin === 'COM') {
            $leads = $leads->where('company_id', $user->id)->get();
        } else {
            $leads = $leads
                ->where('company_id', $user->company_id ?: 102)
                ->where('lead_owner_id', $user->id)
                ->get();
        }

        return response()->json($leads);
    }

    public function fetchMeetings()
    {
        $user = Auth::user();
        $permission = $this->getUserPermission();

        if (!($user->is_admin === 'ADM' || $user->is_admin === 'COM' || ($permission && ($permission->meeting_show == 2 || $permission->meeting_calendar_manage == 2 || $permission->all_meeting_view == 2)))) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $meetings = Meeting::with(['attendees', 'project', 'lead']);

        if ($user->is_admin === 'ADM') {
            if ($activeCompanyId) {
                $meetings->where('company_id', $activeCompanyId);
            }
        } elseif ($user->is_admin === 'COM') {
            $meetings->where('company_id', $user->id);
        } elseif ($permission && $permission->all_meeting_view == 2) {
            $meetings->where('company_id', $user->company_id ?: 102);
        } else {
            $meetings->where('company_id', $user->company_id ?: 102)
                ->where(function ($q) use ($user) {
                    $q->where('auth_id', $user->id)
                      ->orWhereHas('attendees', function ($query) use ($user) {
                          $query->where('user_id', $user->id);
                      });
                });
        }

        $events = $meetings->get()->map(function ($meeting) {
            return [
                'id'         => $meeting->id,
                'title'      => $meeting->title,
                'start'      => $meeting->event_date . 'T' . $meeting->start_time,
                'end'        => $meeting->event_date . 'T' . $meeting->end_time,
                'classNames' => ['bg-' . ($meeting->type ?: 'primary') . '-subtle'],
                'extendedProps' => [
                    'lead_id'           => $meeting->lead_id,
                    'lead_name'         => $meeting->lead->name ?? null,
                    'project_id'        => $meeting->project_id,
                    'project_name'      => $meeting->project->project_name ?? null,
                    'discussion_type'   => $meeting->discussion_type ?? 'general',
                    'reminder_minutes'  => $meeting->reminder_minutes ?? 15,
                    'visible_to_client' => (bool)$meeting->visible_to_client,
                    'has_minutes'       => !empty($meeting->meeting_minutes),
                    'meeting_status'    => $meeting->meeting_status,
                    'location'          => $meeting->location,
                    'description'       => $meeting->description,
                    'type'              => $meeting->type,
                    'start_time'        => $meeting->start_time,
                    'end_time'          => $meeting->end_time,
                    'category_type'     => $meeting->category_type,
                    'client_email'      => $meeting->lead_client_email,
                    'attendees'         => $meeting->attendees->map(fn($a) => [
                        'id'   => $a->id,
                        'name' => $a->name,
                    ])->toArray(),
                ],
            ];
        });

        return response()->json($events);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $permission = $this->getUserPermission();

        if (!($user->is_admin === 'ADM' || $user->is_admin === 'COM' || ($permission && $permission->meeting_delete == 2))) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        $meeting = Meeting::findOrFail($id);
        $activityCompanyId = $meeting->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'company_id'  => $activityCompanyId,
            'auth_id'     => Auth::id(),
            'table_name'  => 'meetings',
            'table_id'    => $meeting->id,
            'operation'   => 'delete',
            'description' => 'Deleted meeting: ' . $meeting->title,
        ]);

        $meeting->delete();

        return redirect()->back()->with('success', 'Meeting deleted successfully');
    }
}
