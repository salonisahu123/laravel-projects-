<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Label;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\ProjectCredential;
use App\Models\ProjectCredentialHistory;
use App\Models\ProjectDeliverable;
use App\Models\ProjectDeliverableRevision;
use App\Models\ProjectDevModule;
use App\Models\ProjectDmPlan;
use App\Models\ProjectGitLog;
use App\Models\ProjectMemberHistory;
use App\Models\ProjectMessage;
use App\Models\ProjectMessageReceipt;
use App\Models\ProjectMobileScreen;
use App\Models\ProjectPostInsight;
use App\Models\ProjectSocialAccount;
use App\Models\ProjectSocialPageLog;
use App\Models\ProjectTestCase;
use App\Models\Permission;
use App\Models\Task;
use App\Models\User;
use App\Services\PerformanceService;
use App\Services\ProjectAssignmentService;
use App\Services\RealtimeNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectWorkspaceController extends Controller
{
    /**
     * Check if current user can access this project's workspace.
     */
    private function authorizeProjectAccess(Project $project): array
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id);
            })
            ->first();

        $isAdmin = $authUser->is_admin === 'ADM';
        $hasAllView = $permission && $permission->all_project_view == 2;
        $isClient = $authUser->is_admin === 'CLI' && (int)$project->client_id === (int)$authUser->id;

        // STRICT ACCESS RULE: Only CURRENTLY active project members (or project creator) can view this project.
        // If an employee was unassigned/reassigned away, they CANNOT view the project anymore,
        // while all their historical tasks/deliverables/performance remain preserved for Admin/Managers.
        $isMember = $project->members()->where('users.id', $authUser->id)->exists()
            || (int)$project->auth_id === (int)$authUser->id;

        $hasViewPerm = $isAdmin
            || $hasAllView
            || $isMember
            || $isClient;

        if (!$hasViewPerm) {
            abort(403, 'You are not currently assigned to this project.');
        }

        $canManage = $isAdmin || ($permission && ($permission->project_edit == 2 || $permission->task_assign == 2));
        $canUpload = $isAdmin || $canManage || $isMember;

        // Granular Workspace & Credentials Permissions
        $canViewFullInfo = !$isClient && ($isAdmin || ($permission && ($permission->project_full_info_view == 2 || $permission->all_project_view == 2)));
        $canViewCredentials = !$isClient && ($isAdmin || $canViewFullInfo || ($permission && $permission->project_credential_view == 2));
        $canAddCredentials = !$isClient && ($isAdmin || $canViewFullInfo || ($permission && $permission->project_credential_add == 2));
        $canEditCredentials = !$isClient && ($isAdmin || $canViewFullInfo || ($permission && $permission->project_credential_edit == 2));
        $canDeleteCredentials = !$isClient && ($isAdmin || ($permission && $permission->project_credential_delete == 2));
        $canViewCredentialHistory = !$isClient && ($isAdmin || $canViewFullInfo || ($permission && $permission->project_credential_history == 2));
        $canEditBrand = !$isClient && ($isAdmin || $canManage || ($permission && $permission->project_brand_edit == 2));
        $canViewHistory = !$isClient && ($isAdmin || $hasAllView || $canManage || ($permission && $permission->project_history_view == 2));
        $canAccessChat = !$isClient && ($isAdmin || $isMember || ($permission && $permission->project_chat_access == 2));

        // Client Portal Permission-Based Visibility (for Client login!)
        $clientViewDeliverables = !$isClient || ($permission && $permission->client_view_deliverables == 2);
        $clientViewModules      = !$isClient || ($permission && $permission->client_view_modules == 2);
        $clientViewTestcases    = !$isClient || ($permission && $permission->client_view_testcases == 2);
        $clientViewBranding     = !$isClient || ($permission && $permission->client_view_branding == 2);
        $clientViewPerformance  = !$isClient || ($permission && $permission->client_view_performance == 2);
        $clientViewTasks        = !$isClient || ($permission && $permission->client_view_tasks == 2);
        $clientViewGit          = !$isClient || ($permission && $permission->client_view_git == 2);

        // Meeting Moments (MOM) Visibility inside Project Workspace
        $canViewMeetings = $isClient
            ? ($permission && $permission->client_view_meetings == 2)
            : ($isAdmin || $canViewFullInfo || ($permission && (
                $permission->meeting_minutes_view == 2 ||
                $permission->meeting_minutes_manage == 2 ||
                $permission->all_meeting_view == 2
            )));
        $canManageMeetings = !$isClient && ($isAdmin || ($permission && (
            $permission->meeting_minutes_manage == 2 ||
            $permission->meeting_calendar_manage == 2 ||
            $permission->meeting_add == 2
        )));

        // Dedicated Client Project Chat (Client + Admin + Per-Project / Role-Authorized Staff) & Forward to Team Group
        $isClientProject = ($project->project_type === 'client' || !empty($project->client_id));
        $clientChatMemberIds = is_array($project->client_chat_member_ids)
            ? array_map('intval', $project->client_chat_member_ids)
            : [];
        $canAccessClientChat = $isClientProject && (
            $isAdmin
            || ($isClient && ($permission && $permission->project_client_chat_access == 2))
            || (!$isClient && (in_array((int)$authUser->id, $clientChatMemberIds, true) || ($permission && $permission->project_client_chat_access == 2)))
        );
        $canForwardClientChat = !$isClient && $canAccessClientChat && $canAccessChat;
        $canManageClientChatMembers = !$isClient && ($isAdmin || $canManage);

        return [
            'user'                       => $authUser,
            'permission'                 => $permission,
            'isAdmin'                    => $isAdmin,
            'hasAllView'                 => $hasAllView,
            'isClient'                   => $isClient,
            'isClientProject'            => $isClientProject,
            'isMember'                   => $isMember,
            'canManage'                  => $canManage,
            'canUpload'                  => $canUpload,
            'canViewFullInfo'            => $canViewFullInfo,
            'canViewCredentials'         => $canViewCredentials,
            'canAddCredentials'          => $canAddCredentials,
            'canEditCredentials'         => $canEditCredentials,
            'canDeleteCredentials'       => $canDeleteCredentials,
            'canViewCredentialHistory'   => $canViewCredentialHistory,
            'canEditBrand'               => $canEditBrand,
            'canViewHistory'             => $canViewHistory,
            'canAccessChat'              => $canAccessChat,
            'canAccessClientChat'        => $canAccessClientChat,
            'canForwardClientChat'       => $canForwardClientChat,
            'canManageClientChatMembers' => $canManageClientChatMembers,
            'canViewMeetings'            => $canViewMeetings,
            'canManageMeetings'          => $canManageMeetings,
            'clientViewDeliverables'     => $clientViewDeliverables,
            'clientViewModules'          => $clientViewModules,
            'clientViewTestcases'        => $clientViewTestcases,
            'clientViewBranding'         => $clientViewBranding,
            'clientViewPerformance'      => $clientViewPerformance,
            'clientViewTasks'            => $clientViewTasks,
            'clientViewGit'              => $clientViewGit,
        ];
    }

    /**
     * Sync or create a linked Task in `tasks` table so no one has to write the same task twice.
     */
    private function syncLinkedTask(
        Project $project,
        string $sourceType,
        int $sourceId,
        string $title,
        ?string $description,
        int $assignToId,
        ?string $fromDate,
        ?string $toDate,
        ?int $existingTaskId = null,
        ?string $statusOverride = null,
        ?string $filePath = null
    ): Task {
        $authUser = Auth::user();
        $from = $fromDate ?: now()->toDateString();
        $to   = $toDate ?: ($fromDate ?: ($project->deadline ?: now()->addDays(2)->toDateString()));
        if (Carbon::parse($to)->lt(Carbon::parse($from))) {
            $to = $from;
        }

        $defaultLabelId = Label::where('table_name', 'tasks')->value('id');

        $task = $existingTaskId ? Task::find($existingTaskId) : null;
        if (!$task) {
            $task = new Task();
            $task->auth_id    = $authUser->id;
            $task->company_id = $project->company_id ?? $authUser->company_id;
            $task->related_to = 'project';
            $task->project_id = $project->id;
            $task->source_type = $sourceType;
            $task->source_id   = $sourceId;
            $task->status     = $statusOverride ?? 'Pending';
            $task->label_id   = $defaultLabelId;
            $task->total_time = 0;
        }

        $task->title       = $title;
        $task->description = $description ?: $title;
        $task->assign_to   = $assignToId;
        $task->from_date   = $from;
        $task->to_date     = $to;
        if ($statusOverride) {
            $task->status = $statusOverride;
            if (in_array($statusOverride, ['Complete', 'Closed']) && !$task->completed_at) {
                $task->completed_at = now();
            }
        }
        if ($filePath) {
            $existingFiles = $task->file ? array_filter(explode(',', $task->file)) : [];
            if (!in_array($filePath, $existingFiles)) {
                $existingFiles[] = $filePath;
            }
            $task->file = implode(',', $existingFiles);
        }

        $task->save();

        // Ensure assignee is linked as active project member & logged in assignment history
        ProjectAssignmentService::attachMember($project, $assignToId, $authUser->id, 'Assigned via project task: ' . $title);

        // Send in-app + real-time FCM push notification to the assigned employee
        RealtimeNotificationService::notifyUsers(
            [$assignToId],
            'New Project Task: ' . $project->project_name,
            $title . ' (Due: ' . Carbon::parse($to)->format('d M Y') . ')',
            'project_task',
            '/projects/' . $project->id . '/workspace',
            $authUser->id,
            $project->company_id ?? $authUser->company_id
        );

        return $task;
    }

    /**
     * Main More Information / Project Workspace View.
     */
    public function workspace(Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        $project->load(['client', 'label', 'members.role', 'members.department', 'auth']);

        $companyId = $project->company_id ?? Auth::user()->company_id;

        // Employees list for assignment dropdowns (Graphic designers, Developers, HR, etc.)
        $employees = User::with(['role', 'department'])
            ->where('is_admin', 'EMP')
            ->when($companyId !== null, fn($q) => $q->where(function ($sub) use ($companyId) {
                $sub->where('company_id', $companyId)->orWhereNull('company_id');
            }))
            ->orderBy('name')
            ->get();

        $dmPlans = ProjectDmPlan::with('deliverables')
            ->where('project_id', $project->id)
            ->orderByDesc('start_date')
            ->get();

        $deliverables = ProjectDeliverable::with(['assignee.role', 'plan', 'task', 'uploader', 'revisions.actor'])
            ->where('project_id', $project->id)
            ->orderByDesc('id')
            ->get();

        $devModules = ProjectDevModule::with(['assignee.role', 'task', 'testCases'])
            ->where('project_id', $project->id)
            ->orderBy('module_name')
            ->orderBy('id')
            ->get();

        $testCases = ProjectTestCase::with(['module', 'tester', 'task'])
            ->where('project_id', $project->id)
            ->orderByDesc('id')
            ->get();

        $mobileScreens = ProjectMobileScreen::with(['module', 'appAssignee.role', 'apiAssignee.role', 'appTask', 'apiTask'])
            ->where('project_id', $project->id)
            ->orderBy('id')
            ->get();

        $gitLogs = ProjectGitLog::with(['pusher.role'])
            ->where('project_id', $project->id)
            ->orderByDesc('pushed_at')
            ->orderByDesc('id')
            ->get();

        $projectTasks = Task::with(['assignee', 'label'])
            ->where('project_id', $project->id)
            ->orderByDesc('id')
            ->get();

        $memberHistories = ProjectMemberHistory::with(['user.role', 'user.department', 'assignedByUser', 'unassignedByUser'])
            ->where('project_id', $project->id)
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->get();

        $activeMemberIds = $project->members->pluck('id')->map(fn($id) => (int)$id)->toArray();
        $clientChatMemberIds = is_array($project->client_chat_member_ids)
            ? array_map('intval', $project->client_chat_member_ids)
            : [];

        $authId = (int)Auth::id();

        // Auto-mark workspace notifications (tasks, meetings, MOM) for this project as read
        try {
            DB::table('notifications')
                ->where('receiver_id', $authId)
                ->where('is_read', 0)
                ->where('source', 'like', '/projects/' . $project->id . '/workspace%')
                ->update(['is_read' => 1, 'updated_at' => now()]);
        } catch (\Throwable $e) {
        }

        $chatMessages = collect();
        $unreadChatCount = 0;
        if ($access['canAccessChat']) {
            ProjectMessageReceipt::where('project_id', $project->id)
                ->where('user_id', $authId)
                ->whereNull('delivered_at')
                ->update(['delivered_at' => now()]);

            $chatMessages = ProjectMessage::with(['sender.role', 'deletedByUser', 'receipts'])
                ->where('project_id', $project->id)
                ->where(function ($q) {
                    $q->where('chat_channel', 'team')->orWhereNull('chat_channel');
                })
                ->orderBy('id')
                ->get()
                ->reject(function ($m) use ($authId) {
                    $hiddenFor = is_array($m->deleted_for_users) ? array_map('intval', $m->deleted_for_users) : [];
                    return in_array($authId, $hiddenFor, true);
                })
                ->values();

            $unreadChatCount = $chatMessages->filter(function ($m) use ($authId) {
                if ($m->deleted_for_everyone) return false;
                $readBy = is_array($m->read_by) ? $m->read_by : [];
                return (int)$m->sender_id !== $authId && !in_array($authId, array_map('intval', $readBy), true);
            })->count();
        }

        $clientChatMessages = collect();
        $unreadClientChatCount = 0;
        if ($access['canAccessClientChat']) {
            ProjectMessageReceipt::where('project_id', $project->id)
                ->where('user_id', $authId)
                ->whereNull('delivered_at')
                ->update(['delivered_at' => now()]);

            $clientChatMessages = ProjectMessage::with(['sender.role', 'deletedByUser', 'receipts'])
                ->where('project_id', $project->id)
                ->where('chat_channel', 'client')
                ->orderBy('id')
                ->get()
                ->reject(function ($m) use ($authId) {
                    $hiddenFor = is_array($m->deleted_for_users) ? array_map('intval', $m->deleted_for_users) : [];
                    return in_array($authId, $hiddenFor, true);
                })
                ->values();

            $unreadClientChatCount = $clientChatMessages->filter(function ($m) use ($authId) {
                if ($m->deleted_for_everyone) return false;
                $readBy = is_array($m->read_by) ? $m->read_by : [];
                return (int)$m->sender_id !== $authId && !in_array($authId, array_map('intval', $readBy), true);
            })->count();
        }

        $projectMeetings = collect();
        if ($access['canViewMeetings']) {
            $mQuery = Meeting::with(['attendees', 'minutesAuthor', 'auth'])
                ->where('project_id', $project->id)
                ->orderByDesc('event_date')
                ->orderByDesc('id');
            if ($access['isClient']) {
                $mQuery->where(function ($q) {
                    $q->where('visible_to_client', true)
                      ->orWhere('discussion_type', 'client_discussion');
                });
            }
            $projectMeetings = $mQuery->get();
        }

        $credentials = collect();
        $credentialHistories = collect();
        if ($access['canViewCredentials']) {
            $credentials = ProjectCredential::with(['creator', 'updater', 'histories.actor'])
                ->where('project_id', $project->id)
                ->orderByDesc('id')
                ->get();
        }
        if ($access['canViewCredentialHistory']) {
            $credentialHistories = ProjectCredentialHistory::with(['actor', 'credential'])
                ->where('project_id', $project->id)
                ->orderByDesc('id')
                ->get();
        }

        $performance     = PerformanceService::calculateProjectPerformance($project);
        $teamPerformance = PerformanceService::calculateProjectTeamPerformance($project);

        // Digital Marketing: Social Media Accounts & Daily Page Growth Logs
        $socialAccounts = ProjectSocialAccount::with(['manager.role'])
            ->where('project_id', $project->id)
            ->orderBy('id')
            ->get();

        $socialPageLogs = ProjectSocialPageLog::with(['account', 'logger.role'])
            ->where('project_id', $project->id)
            ->orderByDesc('log_date')
            ->orderByDesc('id')
            ->get();

        $totalFollowers = (int)$socialAccounts->sum('current_followers');
        $totalStartingFollowers = (int)$socialAccounts->sum('starting_followers');
        $netFollowerGrowth = $totalFollowers - $totalStartingFollowers;

        $totalPostViews = (int)$deliverables->sum('views_count');
        $totalPostLikes = (int)$deliverables->sum('likes_count');
        $totalPostComments = (int)$deliverables->sum('comments_count');
        $totalPostShares = (int)$deliverables->sum('shares_count');
        $totalPostReach = (int)$deliverables->sum('reach_count');

        $activeDeliverablesWithMetrics = $deliverables->filter(fn($d) => $d->views_count > 0 || $d->likes_count > 0 || !empty($d->live_post_url));
        $avgEngagementRate = $activeDeliverablesWithMetrics->count() > 0
            ? round($activeDeliverablesWithMetrics->avg('engagement_rate'), 2)
            : 0;

        $topPerformingPosts = $deliverables->filter(fn($d) => $d->views_count > 0 || $d->likes_count > 0)
            ->sortByDesc(fn($d) => ($d->views_count * 1) + ($d->likes_count * 5) + ($d->comments_count * 10))
            ->take(6)
            ->values();

        $calendarEvents = $deliverables->map(function ($d) {
            $date = null;
            $isPublished = false;
            if (!empty($d->published_at)) {
                $date = \Carbon\Carbon::parse($d->published_at)->format('Y-m-d');
                $isPublished = true;
            } elseif (!empty($d->deadline)) {
                $date = \Carbon\Carbon::parse($d->deadline)->format('Y-m-d');
            } elseif (!empty($d->assigned_date)) {
                $date = \Carbon\Carbon::parse($d->assigned_date)->format('Y-m-d');
            }

            $platform = 'instagram';
            $url = strtolower($d->live_post_url ?? '');
            if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) $platform = 'youtube';
            elseif (str_contains($url, 'facebook.com') || str_contains($url, 'fb.com')) $platform = 'facebook';
            elseif (str_contains($url, 'linkedin.com')) $platform = 'linkedin';
            elseif (str_contains($url, 'twitter.com') || str_contains($url, 'x.com')) $platform = 'twitter';
            elseif (str_contains($url, 'google') || str_contains($url, 'maps')) $platform = 'gmb';

            return [
                'id'               => $d->id,
                'title'            => $d->title,
                'description'      => $d->description,
                'category'         => $d->category ?? 'poster',
                'date'             => $date,
                'time'             => $d->published_at ? \Carbon\Carbon::parse($d->published_at)->format('h:i A') : null,
                'is_published'     => $isPublished,
                'status'           => $d->status,
                'client_status'    => $d->client_status,
                'rejection_reason' => $d->rejection_reason,
                'live_post_url'    => $d->live_post_url,
                'views_count'      => (int)$d->views_count,
                'likes_count'      => (int)$d->likes_count,
                'comments_count'   => (int)$d->comments_count,
                'shares_count'     => (int)$d->shares_count,
                'reach_count'      => (int)$d->reach_count,
                'engagement_rate'  => (float)$d->engagement_rate,
                'assignee_name'    => $d->assignee?->name ?? 'Unassigned',
                'plan_label'       => $d->plan?->period_label ?? 'General',
                'platform'         => $platform,
            ];
        })->filter(fn($ev) => !empty($ev['date']))->values();

        // Prepare Visual Growth Chart Data for Social Analytics
        $growthChartLogs = $socialPageLogs->sortBy('log_date')->values();
        $allDates = $growthChartLogs->pluck('log_date')
            ->filter()
            ->map(fn($d) => $d->format('Y-m-d'))
            ->unique()
            ->sort()
            ->values();

        $dateLabels = $allDates->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))->values()->toArray();
        $logsByDate = $growthChartLogs->groupBy(fn($l) => $l->log_date ? $l->log_date->format('Y-m-d') : '');
        $logsByAccountAndDate = [];
        foreach ($growthChartLogs as $l) {
            if ($l->log_date) {
                $logsByAccountAndDate[$l->social_account_id][$l->log_date->format('Y-m-d')] = $l;
            }
        }

        $allFollowers = [];
        $allNetGain = [];
        $allReach = [];
        $allVisits = [];
        $bestDayGain = -999999;
        $bestDayLabel = 'N/A';
        $peakReach = -1;
        $peakReachLabel = 'N/A';

        foreach ($allDates as $d) {
            $dateLabel = \Carbon\Carbon::parse($d)->format('d M');
            $dayLogs = $logsByDate->get($d, collect());
            $totFollowers = (int)$dayLogs->sum('followers_count');
            $totNet = (int)$dayLogs->sum('net_followers_change');
            $totReach = (int)$dayLogs->sum('impressions_reach');
            $totVisits = (int)$dayLogs->sum('profile_visits');

            $allFollowers[] = $totFollowers;
            $allNetGain[] = $totNet;
            $allReach[] = $totReach;
            $allVisits[] = $totVisits;

            if ($totNet > $bestDayGain) {
                $bestDayGain = $totNet;
                $bestDayLabel = $dateLabel . " (+" . number_format($totNet) . ")";
            }
            if ($totReach > $peakReach) {
                $peakReach = $totReach;
                $peakReachLabel = $dateLabel . " (" . number_format($totReach) . ")";
            }
        }

        $totalNetGain = array_sum($allNetGain);
        $avgDailyGain = count($allDates) > 0 ? round($totalNetGain / count($allDates)) : 0;

        $accountSeries = [];
        foreach ($socialAccounts as $acc) {
            $accFollowers = [];
            $accNetGain = [];
            $accReach = [];
            $accVisits = [];
            $lastKnownFollowers = (int)$acc->starting_followers;

            $accBestGain = -999999;
            $accBestDay = 'N/A';
            $accPeakReach = -1;
            $accPeakDay = 'N/A';

            foreach ($allDates as $d) {
                $dateLabel = \Carbon\Carbon::parse($d)->format('d M');
                $l = $logsByAccountAndDate[$acc->id][$d] ?? null;
                if ($l) {
                    $lastKnownFollowers = (int)$l->followers_count;
                    $net = (int)$l->net_followers_change;
                    $rch = (int)$l->impressions_reach;
                    $vst = (int)$l->profile_visits;
                } else {
                    $net = 0;
                    $rch = 0;
                    $vst = 0;
                }
                $accFollowers[] = $lastKnownFollowers;
                $accNetGain[] = $net;
                $accReach[] = $rch;
                $accVisits[] = $vst;

                if ($net > $accBestGain) {
                    $accBestGain = $net;
                    $accBestDay = $dateLabel . " (+" . number_format($net) . ")";
                }
                if ($rch > $accPeakReach) {
                    $accPeakReach = $rch;
                    $accPeakDay = $dateLabel . " (" . number_format($rch) . ")";
                }
            }

            $accTotalGain = array_sum($accNetGain);
            $accAvgGain = count($allDates) > 0 ? round($accTotalGain / count($allDates)) : 0;

            $accountSeries[$acc->id] = [
                'id'        => $acc->id,
                'name'      => $acc->page_name,
                'platform'  => $acc->platform,
                'followers' => $accFollowers,
                'net_gain'  => $accNetGain,
                'reach'     => $accReach,
                'visits'    => $accVisits,
                'insights'  => [
                    'best_growth_day' => $accBestGain > -999999 ? $accBestDay : 'N/A',
                    'peak_reach'      => $accPeakReach > 0 ? $accPeakDay : 'N/A',
                    'total_gain'      => ($accTotalGain >= 0 ? '+' : '') . number_format($accTotalGain),
                    'avg_daily_gain'  => ($accAvgGain >= 0 ? '+' : '') . number_format($accAvgGain) . ' / day',
                ]
            ];
        }

        $growthChartData = [
            'has_data'     => count($allDates) > 0,
            'dates'        => $dateLabels,
            'raw_dates'    => $allDates->toArray(),
            'all'          => [
                'followers' => $allFollowers,
                'net_gain'  => $allNetGain,
                'reach'     => $allReach,
                'visits'    => $allVisits,
                'insights'  => [
                    'best_growth_day' => $bestDayGain > -999999 ? $bestDayLabel : 'N/A',
                    'peak_reach'      => $peakReach > 0 ? $peakReachLabel : 'N/A',
                    'total_gain'      => ($totalNetGain >= 0 ? '+' : '') . number_format($totalNetGain),
                    'avg_daily_gain'  => ($avgDailyGain >= 0 ? '+' : '') . number_format($avgDailyGain) . ' / day',
                    'days_count'      => count($allDates),
                ]
            ],
            'accounts'     => $accountSeries,
        ];

        return view('project.workspace', compact(
            'project',
            'employees',
            'dmPlans',
            'deliverables',
            'devModules',
            'testCases',
            'mobileScreens',
            'gitLogs',
            'projectTasks',
            'memberHistories',
            'activeMemberIds',
            'clientChatMemberIds',
            'chatMessages',
            'unreadChatCount',
            'clientChatMessages',
            'unreadClientChatCount',
            'projectMeetings',
            'credentials',
            'credentialHistories',
            'socialAccounts',
            'socialPageLogs',
            'growthChartData',
            'totalFollowers',
            'netFollowerGrowth',
            'totalPostViews',
            'totalPostLikes',
            'totalPostComments',
            'totalPostShares',
            'totalPostReach',
            'avgEngagementRate',
            'topPerformingPosts',
            'calendarEvents',
            'performance',
            'teamPerformance',
            'access'
        ));
    }

    /* ================================================================
       DIGITAL MARKETING PLANS (MONTHLY / WEEKLY TARGETS)
    ================================================================ */

    public function storePlan(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage']) abort(403);

        $data = $request->validate([
            'plan_period_type' => 'required|in:monthly,weekly',
            'period_label'     => 'required|string|max:120',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'target_videos'    => 'nullable|integer|min:0',
            'target_posters'   => 'nullable|integer|min:0',
            'target_reels'     => 'nullable|integer|min:0',
            'target_other'     => 'nullable|integer|min:0',
            'notes'            => 'nullable|string',
        ]);

        $data['project_id']     = $project->id;
        $data['auth_id']        = Auth::id();
        $data['company_id']     = $project->company_id ?? Auth::user()->company_id;
        $data['target_videos']  = (int)($data['target_videos'] ?? 0);
        $data['target_posters'] = (int)($data['target_posters'] ?? 0);
        $data['target_reels']   = (int)($data['target_reels'] ?? 0);
        $data['target_other']   = (int)($data['target_other'] ?? 0);

        $plan = ProjectDmPlan::create($data);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_dm_plans',
            'table_id'    => $plan->id,
            'operation'   => 'create',
            'description' => "Added {$plan->plan_period_type} plan ({$plan->period_label}) to {$project->project_name}",
        ]);

        return back()->with('success', 'Marketing plan added successfully!')->with('active_tab', 'plans');
    }

    public function updatePlan(Request $request, Project $project, ProjectDmPlan $plan)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $plan->project_id !== $project->id) abort(403);

        $data = $request->validate([
            'plan_period_type' => 'required|in:monthly,weekly',
            'period_label'     => 'required|string|max:120',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'target_videos'    => 'nullable|integer|min:0',
            'target_posters'   => 'nullable|integer|min:0',
            'target_reels'     => 'nullable|integer|min:0',
            'target_other'     => 'nullable|integer|min:0',
            'notes'            => 'nullable|string',
        ]);

        $data['target_videos']  = (int)($data['target_videos'] ?? 0);
        $data['target_posters'] = (int)($data['target_posters'] ?? 0);
        $data['target_reels']   = (int)($data['target_reels'] ?? 0);
        $data['target_other']   = (int)($data['target_other'] ?? 0);

        $plan->update($data);

        return back()->with('success', 'Marketing plan updated successfully!')->with('active_tab', 'plans');
    }

    public function destroyPlan(Project $project, ProjectDmPlan $plan)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $plan->project_id !== $project->id) abort(403);

        ProjectDeliverable::where('plan_id', $plan->id)->update(['plan_id' => null]);
        $plan->delete();

        return back()->with('success', 'Marketing plan deleted successfully!')->with('active_tab', 'plans');
    }

    /* ================================================================
       DIGITAL MARKETING: SOCIAL ACCOUNTS, DAILY PAGE LOGS & POST INSIGHTS
    ================================================================ */

    public function storeSocialAccount(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage']) abort(403);

        $plat = strtolower((string)$request->input('platform'));
        if ($plat === 'google_my_business') $plat = 'gmb';
        $request->merge(['platform' => $plat]);

        $data = $request->validate([
            'platform'           => 'required|in:instagram,facebook,youtube,linkedin,twitter,gmb,pinterest,other',
            'page_name'          => 'required|string|max:150',
            'handle'             => 'nullable|string|max:100',
            'page_url'           => 'nullable|url|max:500',
            'assigned_to'        => 'nullable|exists:users,id',
            'starting_followers' => 'nullable|integer|min:0',
            'current_followers'  => 'nullable|integer|min:0',
            'notes'              => 'nullable|string',
        ]);

        $data['project_id']         = $project->id;
        $data['auth_id']            = Auth::id();
        $data['company_id']         = $project->company_id ?? Auth::user()->company_id;
        $data['starting_followers'] = (int)($data['starting_followers'] ?? 0);
        $data['current_followers']  = (int)($data['current_followers'] ?? $data['starting_followers']);

        $account = ProjectSocialAccount::create($data);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => $project->company_id,
            'table_name'  => 'project_social_accounts',
            'table_id'    => $account->id,
            'operation'   => 'create',
            'description' => "Added social account '{$account->page_name}' ({$account->platform}) to project {$project->project_name}",
        ]);

        return redirect()->to(route('projects.workspace', $project->id) . '?tab=social_analytics')
            ->with('success', 'Social account added successfully!')
            ->with('active_tab', 'social_analytics');
    }

    public function updateSocialAccount(Request $request, Project $project, ProjectSocialAccount $account)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $account->project_id !== $project->id) abort(403);

        $plat = strtolower((string)$request->input('platform'));
        if ($plat === 'google_my_business') $plat = 'gmb';
        $request->merge(['platform' => $plat]);

        $data = $request->validate([
            'platform'           => 'required|in:instagram,facebook,youtube,linkedin,twitter,gmb,pinterest,other',
            'page_name'          => 'required|string|max:150',
            'handle'             => 'nullable|string|max:100',
            'page_url'           => 'nullable|url|max:500',
            'assigned_to'        => 'nullable|exists:users,id',
            'starting_followers' => 'nullable|integer|min:0',
            'current_followers'  => 'nullable|integer|min:0',
            'notes'              => 'nullable|string',
        ]);

        $account->update($data);

        return redirect()->to(route('projects.workspace', $project->id) . '?tab=social_analytics')
            ->with('success', 'Social account updated successfully!')
            ->with('active_tab', 'social_analytics');
    }

    public function destroySocialAccount(Project $project, ProjectSocialAccount $account)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $account->project_id !== $project->id) abort(403);

        $account->logs()->delete();
        $account->delete();

        return redirect()->to(route('projects.workspace', $project->id) . '?tab=social_analytics')
            ->with('success', 'Social account deleted successfully!')
            ->with('active_tab', 'social_analytics');
    }

    public function storeSocialPageLog(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canUpload']) abort(403);

        $request->merge([
            'social_account_id' => $request->input('social_account_id') ?: $request->input('project_social_account_id'),
            'impressions_reach' => $request->input('impressions_reach') !== null ? $request->input('impressions_reach') : $request->input('impressions', 0),
        ]);

        $data = $request->validate([
            'social_account_id'    => 'required|exists:project_social_accounts,id',
            'log_date'             => 'required|date',
            'followers_count'      => 'required|integer|min:0',
            'net_followers_change' => 'nullable|integer',
            'profile_visits'       => 'nullable|integer|min:0',
            'impressions_reach'    => 'nullable|integer|min:0',
            'posts_count'          => 'nullable|integer|min:0',
            'performance_status'   => 'required|in:good,steady,needs_boost',
            'notes'                => 'nullable|string',
        ]);

        $account = ProjectSocialAccount::where('id', $data['social_account_id'])->where('project_id', $project->id)->firstOrFail();

        // Calculate net change compared to previous log or starting followers if not manually set
        $prevLog = ProjectSocialPageLog::where('social_account_id', $account->id)
            ->where('log_date', '<', $data['log_date'])
            ->orderByDesc('log_date')
            ->first();

        $baseline = $prevLog ? $prevLog->followers_count : $account->starting_followers;
        $netChange = isset($data['net_followers_change']) && $data['net_followers_change'] !== '' && $data['net_followers_change'] !== null
            ? (int)$data['net_followers_change']
            : ((int)$data['followers_count'] - (int)$baseline);

        $log = ProjectSocialPageLog::updateOrCreate(
            [
                'social_account_id' => $account->id,
                'log_date'          => $data['log_date'],
            ],
            [
                'project_id'           => $project->id,
                'company_id'           => $project->company_id ?? Auth::user()->company_id,
                'auth_id'              => Auth::id(),
                'followers_count'      => (int)$data['followers_count'],
                'net_followers_change' => $netChange,
                'profile_visits'       => (int)($data['profile_visits'] ?? 0),
                'impressions_reach'    => (int)($data['impressions_reach'] ?? 0),
                'posts_count'          => (int)($data['posts_count'] ?? 0),
                'performance_status'   => $data['performance_status'],
                'notes'                => $data['notes'] ?? null,
            ]
        );

        // Also update account's current followers
        $account->current_followers = (int)$data['followers_count'];
        $account->save();

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => $project->company_id,
            'table_name'  => 'project_social_page_logs',
            'table_id'    => $log->id,
            'operation'   => 'log_daily',
            'description' => "Logged daily stats for '{$account->page_name}': {$data['followers_count']} followers (" . ($netChange >= 0 ? "+{$netChange}" : $netChange) . ")",
        ]);

        return redirect()->to(route('projects.workspace', $project->id) . '?tab=social_analytics')
            ->with('success', 'Daily page performance metrics saved!')
            ->with('active_tab', 'social_analytics');
    }

    public function destroySocialPageLog(Project $project, ProjectSocialPageLog $log)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $log->project_id !== $project->id) abort(403);

        $log->delete();

        return redirect()->to(route('projects.workspace', $project->id) . '?tab=social_analytics')
            ->with('success', 'Page log record deleted!')
            ->with('active_tab', 'social_analytics');
    }

    public function storePostInsights(Request $request, Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canUpload'] || $deliverable->project_id !== $project->id) abort(403);

        $data = $request->validate([
            'live_post_url'   => 'nullable|url|max:500',
            'published_at'    => 'nullable|date',
            'log_date'        => 'nullable|date',
            'views_count'     => 'nullable|integer|min:0',
            'likes_count'     => 'nullable|integer|min:0',
            'comments_count'  => 'nullable|integer|min:0',
            'shares_count'    => 'nullable|integer|min:0',
            'reach_count'     => 'nullable|integer|min:0',
            'notes'           => 'nullable|string',
        ]);

        $views = (int)($data['views_count'] ?? 0);
        $likes = (int)($data['likes_count'] ?? 0);
        $comments = (int)($data['comments_count'] ?? 0);
        $shares = (int)($data['shares_count'] ?? 0);
        $reach = (int)($data['reach_count'] ?? 0);

        // Engagement Rate calculation: ((Likes + Comments + Shares) / Impressions or Views) * 100
        $denom = max($reach, $views);
        $engagementRate = 0;
        if ($denom > 0) {
            $engagementRate = round((($likes + $comments + $shares) / $denom) * 100, 2);
        }

        // Update Deliverable
        if (!empty($data['live_post_url'])) {
            $deliverable->live_post_url = $data['live_post_url'];
        }
        if (!empty($data['published_at'])) {
            $deliverable->published_at = $data['published_at'];
        }
        $deliverable->views_count        = $views;
        $deliverable->likes_count        = $likes;
        $deliverable->comments_count     = $comments;
        $deliverable->shares_count       = $shares;
        $deliverable->reach_count        = $reach;
        $deliverable->engagement_rate    = $engagementRate;
        $deliverable->metrics_updated_at = now();
        $deliverable->save();

        // Create Insight History Record
        ProjectPostInsight::create([
            'deliverable_id'  => $deliverable->id,
            'project_id'      => $project->id,
            'company_id'      => $project->company_id ?? Auth::user()->company_id,
            'auth_id'         => Auth::id(),
            'log_date'        => $data['log_date'] ?? now()->toDateString(),
            'views_count'     => $views,
            'likes_count'     => $likes,
            'comments_count'  => $comments,
            'shares_count'    => $shares,
            'reach_count'     => $reach,
            'engagement_rate' => $engagementRate,
            'notes'           => $data['notes'] ?? null,
        ]);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => $project->company_id,
            'table_name'  => 'project_deliverables',
            'table_id'    => $deliverable->id,
            'operation'   => 'log_insights',
            'description' => "Updated post insights for '{$deliverable->title}': {$views} views, {$likes} likes, {$comments} comments ({$engagementRate}% ER)",
        ]);

        $targetTab = $request->input('active_tab', 'deliverables');
        return redirect()->to(route('projects.workspace', $project->id) . '?tab=' . $targetTab)
            ->with('success', 'Post insights & engagement metrics updated successfully!')
            ->with('active_tab', $targetTab);
    }

    /* ================================================================
       DELIVERABLES (DM POSTERS/VIDEOS, HR TASKS, OTHER ITEMS)
    ================================================================ */

    public function storeDeliverable(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] && !$access['isMember']) abort(403);

        $data = $request->validate([
            'plan_id'       => 'nullable|exists:project_dm_plans,id',
            'category'      => 'required|string|max:50',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'assigned_to'   => 'nullable|exists:users,id',
            'assigned_date' => 'nullable|date',
            'deadline'      => 'nullable|date',
            'status'        => 'nullable|in:pending,in_progress,submitted,approved,rejected,completed',
        ]);

        $deliverable = ProjectDeliverable::create([
            'project_id'    => $project->id,
            'plan_id'       => $data['plan_id'] ?? null,
            'auth_id'       => Auth::id(),
            'company_id'    => $project->company_id ?? Auth::user()->company_id,
            'category'      => $data['category'],
            'title'         => $data['title'],
            'description'   => $data['description'] ?? null,
            'assigned_to'   => $data['assigned_to'] ?? null,
            'assigned_date' => $data['assigned_date'] ?? now()->toDateString(),
            'deadline'      => $data['deadline'] ?? ($data['assigned_date'] ?? $project->deadline),
            'status'        => $data['status'] ?? 'pending',
            'client_status' => 'pending',
        ]);

        // Auto-create linked Task if an employee is assigned
        if (!empty($deliverable->assigned_to) && $request->boolean('auto_create_task', true)) {
            $taskTitle = '[' . ucfirst(str_replace('_', ' ', $deliverable->category)) . '] ' . $deliverable->title;
            $task = $this->syncLinkedTask(
                $project,
                'deliverable',
                $deliverable->id,
                $taskTitle,
                $deliverable->description,
                (int)$deliverable->assigned_to,
                $deliverable->assigned_date,
                $deliverable->deadline
            );
            $deliverable->task_id = $task->id;
            $deliverable->save();

            ProjectDeliverableRevision::create([
                'deliverable_id' => $deliverable->id,
                'action_by'      => Auth::id(),
                'action_type'    => 'assigned',
                'remarks'        => 'Assigned to ' . optional($deliverable->assignee)->name . ' & synced to Task #' . $task->id,
            ]);
        }

        return back()->with('success', 'Deliverable added' . ($deliverable->task_id ? ' & Task auto-assigned!' : '!'))->with('active_tab', 'deliverables');
    }

    public function updateDeliverable(Request $request, Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if ((!$access['canManage'] && (int)$deliverable->assigned_to !== (int)Auth::id()) || $deliverable->project_id !== $project->id) {
            abort(403);
        }

        $data = $request->validate([
            'plan_id'       => 'nullable|exists:project_dm_plans,id',
            'category'      => 'required|string|max:50',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'assigned_to'   => 'nullable|exists:users,id',
            'assigned_date' => 'nullable|date',
            'deadline'      => 'nullable|date',
            'status'        => 'required|in:pending,in_progress,submitted,approved,rejected,completed',
        ]);

        $deliverable->fill($data);
        if (in_array($data['status'], ['approved', 'completed']) && !$deliverable->completed_at) {
            $deliverable->completed_at = now();
            if ($data['status'] === 'approved') {
                $deliverable->client_status = 'approved';
            }
        }
        $deliverable->save();

        // Sync linked task if assignee is set
        if (!empty($deliverable->assigned_to)) {
            $taskStatus = match ($deliverable->status) {
                'in_progress'          => 'In Progress',
                'approved', 'completed' => 'Complete',
                default                => null,
            };
            $task = $this->syncLinkedTask(
                $project,
                'deliverable',
                $deliverable->id,
                '[' . ucfirst(str_replace('_', ' ', $deliverable->category)) . '] ' . $deliverable->title,
                $deliverable->description,
                (int)$deliverable->assigned_to,
                $deliverable->assigned_date,
                $deliverable->deadline,
                $deliverable->task_id,
                $taskStatus
            );
            if (!$deliverable->task_id) {
                $deliverable->task_id = $task->id;
                $deliverable->save();
            }
        }

        return back()->with('success', 'Deliverable updated successfully!')->with('active_tab', 'deliverables');
    }

    public function destroyDeliverable(Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $deliverable->project_id !== $project->id) abort(403);

        ProjectDeliverableRevision::where('deliverable_id', $deliverable->id)->delete();
        $deliverable->delete();

        return back()->with('success', 'Deliverable deleted successfully!')->with('active_tab', 'deliverables');
    }

    /**
     * Quick Assign / Reassign a Deliverable to a specific employee for a specific date.
     */
    public function assignDeliverableTask(Request $request, Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $deliverable->project_id !== $project->id) abort(403);

        $data = $request->validate([
            'assigned_to'   => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'deadline'      => 'required|date|after_or_equal:assigned_date',
        ]);

        $deliverable->assigned_to   = $data['assigned_to'];
        $deliverable->assigned_date = $data['assigned_date'];
        $deliverable->deadline      = $data['deadline'];
        if ($deliverable->status === 'rejected') {
            $deliverable->status = 'in_progress';
        }
        $deliverable->save();

        $task = $this->syncLinkedTask(
            $project,
            'deliverable',
            $deliverable->id,
            '[' . ucfirst(str_replace('_', ' ', $deliverable->category)) . '] ' . $deliverable->title,
            $deliverable->description,
            (int)$data['assigned_to'],
            $data['assigned_date'],
            $data['deadline'],
            $deliverable->task_id
        );

        $deliverable->task_id = $task->id;
        $deliverable->save();

        $empName = User::where('id', $data['assigned_to'])->value('name') ?? 'Employee';
        ProjectDeliverableRevision::create([
            'deliverable_id' => $deliverable->id,
            'action_by'      => Auth::id(),
            'action_type'    => 'assigned',
            'remarks'        => "Assigned to {$empName} for {$data['assigned_date']} (Deadline: {$data['deadline']}) — Linked Task #{$task->id}",
        ]);

        return back()->with('success', "Task assigned to {$empName} for " . Carbon::parse($data['assigned_date'])->format('d M Y') . "! Automatically synced to Task module.")->with('active_tab', 'deliverables');
    }

    /**
     * Graphic Team / Employee uploads completed Poster, Video, or File/Link.
     */
    public function uploadDeliverable(Request $request, Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canUpload'] || $deliverable->project_id !== $project->id) abort(403);

        $request->validate([
            'uploaded_file' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg,mp4,mov,avi,webm,pdf,doc,docx,zip,psd,ai,xlsx|max:51200',
            'uploaded_link' => 'nullable|url|max:500',
            'remarks'       => 'nullable|string|max:1000',
        ]);

        if (!$request->hasFile('uploaded_file') && !$request->filled('uploaded_link')) {
            return back()->with('error', 'Please upload a file (Poster/Video/Doc) or paste a Drive/Canva link.')->with('active_tab', 'deliverables');
        }

        $filePath = $deliverable->uploaded_file;
        if ($request->hasFile('uploaded_file')) {
            $file = $request->file('uploaded_file');
            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $dir = public_path('uploads/deliverables');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $file->move($dir, $filename);
            $filePath = 'uploads/deliverables/' . $filename;
        }

        $deliverable->uploaded_file = $filePath;
        if ($request->filled('uploaded_link')) {
            $deliverable->uploaded_link = $request->uploaded_link;
        }
        $deliverable->uploaded_by   = Auth::id();
        $deliverable->uploaded_at   = now();
        $deliverable->status        = 'submitted';
        $deliverable->client_status = 'pending';
        $deliverable->save();

        // Sync file into linked Task if exists
        if ($deliverable->task_id && $filePath) {
            $task = Task::find($deliverable->task_id);
            if ($task) {
                $existing = $task->file ? array_filter(explode(',', $task->file)) : [];
                $existing[] = $filePath;
                $task->file = implode(',', array_unique($existing));
                if ($task->status === 'Pending') {
                    $task->status = 'In Progress';
                }
                $task->save();
            }
        }

        ProjectDeliverableRevision::create([
            'deliverable_id' => $deliverable->id,
            'action_by'      => Auth::id(),
            'action_type'    => 'uploaded',
            'file_path'      => $filePath,
            'link_url'       => $request->uploaded_link,
            'remarks'        => $request->remarks ?: 'Creative / deliverable uploaded for review',
        ]);

        return back()->with('success', 'Deliverable uploaded and submitted for review!')->with('active_tab', 'deliverables');
    }

    /**
     * Client / Manager Review: Approve OR Reject (with Reason) a Deliverable.
     */
    public function reviewDeliverable(Request $request, Project $project, ProjectDeliverable $deliverable)
    {
        $access = $this->authorizeProjectAccess($project);
        if ((!$access['canManage'] && !$access['isClient']) || $deliverable->project_id !== $project->id) {
            abort(403);
        }

        $data = $request->validate([
            'action' => 'required|in:approve,reject',
            'reason' => 'nullable|string|max:1500|required_if:action,reject',
        ]);

        if ($data['action'] === 'approve') {
            $deliverable->status        = 'approved';
            $deliverable->client_status = 'approved';
            $deliverable->completed_at  = now();
            $deliverable->save();

            if ($deliverable->task_id) {
                $task = Task::find($deliverable->task_id);
                if ($task && !in_array($task->status, ['Complete', 'Closed'])) {
                    $task->status          = 'Complete';
                    $task->completed_at    = now();
                    $task->complete_remark = $data['reason'] ?: 'Approved by client/manager';
                    $task->save();
                }
            }

            ProjectDeliverableRevision::create([
                'deliverable_id' => $deliverable->id,
                'action_by'      => Auth::id(),
                'action_type'    => 'approved',
                'file_path'      => $deliverable->uploaded_file,
                'link_url'       => $deliverable->uploaded_link,
                'remarks'        => $data['reason'] ?: 'Approved',
            ]);

            $msg = 'Deliverable approved & marked achieved!';
        } else {
            $deliverable->status           = 'rejected';
            $deliverable->client_status    = 'rejected';
            $deliverable->rejection_count  = (int)$deliverable->rejection_count + 1;
            $deliverable->rejection_reason = $data['reason'];
            $deliverable->rejected_at      = now();
            $deliverable->completed_at     = null;
            $deliverable->save();

            // Reopen linked Task for revision
            if ($deliverable->task_id) {
                $task = Task::find($deliverable->task_id);
                if ($task) {
                    $task->status          = 'In Progress';
                    $task->reassign_remark = 'Client Rejected: ' . $data['reason'];
                    $task->completed_at    = null;
                    $task->save();
                }
            }

            ProjectDeliverableRevision::create([
                'deliverable_id' => $deliverable->id,
                'action_by'      => Auth::id(),
                'action_type'    => 'rejected',
                'file_path'      => $deliverable->uploaded_file,
                'link_url'       => $deliverable->uploaded_link,
                'remarks'        => $data['reason'],
            ]);

            // Notify assigned designer
            if ($deliverable->assigned_to) {
                try {
                    DB::table('notifications')->insert([
                        'auth_id'     => Auth::id(),
                        'receiver_id' => $deliverable->assigned_to,
                        'company_id'  => $project->company_id ?? Auth::user()->company_id,
                        'title'       => 'Deliverable Rejected: ' . $deliverable->title,
                        'message'     => 'Reason: ' . $data['reason'],
                        'type'        => 'project_review',
                        'source'      => '/projects/' . $project->id . '/workspace',
                        'is_read'     => 0,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                } catch (\Throwable $e) {
                }
            }

            $msg = 'Client rejection logged (Total Rejections: ' . $deliverable->rejection_count . ') and sent back for revision.';
        }

        return back()->with('success', $msg)->with('active_tab', 'deliverables');
    }

    /* ================================================================
       DEVELOPMENT MODULES & FUNCTIONALITIES CRUD
    ================================================================ */

    public function storeDevModule(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] && !$access['isMember']) abort(403);

        $data = $request->validate([
            'module_name'         => 'required|string|max:255',
            'functionality_title' => 'required|string|max:255',
            'description'         => 'nullable|string',
            'priority'            => 'required|in:low,medium,high,critical',
            'assigned_to'         => 'nullable|exists:users,id',
            'start_date'          => 'nullable|date',
            'deadline'            => 'nullable|date',
            'status'              => 'nullable|in:pending,in_progress,testing,completed,blocked',
            'progress_percent'    => 'nullable|integer|min:0|max:100',
        ]);

        $status = $data['status'] ?? 'pending';
        $progress = $status === 'completed' ? 100 : (int)($data['progress_percent'] ?? 0);

        $module = ProjectDevModule::create([
            'project_id'          => $project->id,
            'auth_id'             => Auth::id(),
            'company_id'          => $project->company_id ?? Auth::user()->company_id,
            'module_name'         => $data['module_name'],
            'functionality_title' => $data['functionality_title'],
            'description'         => $data['description'] ?? null,
            'priority'            => $data['priority'],
            'assigned_to'         => $data['assigned_to'] ?? null,
            'start_date'          => $data['start_date'] ?? now()->toDateString(),
            'deadline'            => $data['deadline'] ?? $project->deadline,
            'status'              => $status,
            'progress_percent'    => $progress,
            'completed_at'        => $status === 'completed' ? now() : null,
        ]);

        // Auto-sync task if developer is assigned
        if (!empty($module->assigned_to) && $request->boolean('auto_create_task', true)) {
            $task = $this->syncLinkedTask(
                $project,
                'dev_module',
                $module->id,
                "[{$module->module_name}] {$module->functionality_title}",
                $module->description,
                (int)$module->assigned_to,
                $module->start_date,
                $module->deadline
            );
            $module->task_id = $task->id;
            $module->save();
        }

        return back()->with('success', 'Module functionality added' . ($module->task_id ? ' & Task auto-assigned!' : '!'))->with('active_tab', 'modules');
    }

    public function updateDevModule(Request $request, Project $project, ProjectDevModule $module)
    {
        $access = $this->authorizeProjectAccess($project);
        if ((!$access['canManage'] && (int)$module->assigned_to !== (int)Auth::id()) || $module->project_id !== $project->id) {
            abort(403);
        }

        $data = $request->validate([
            'module_name'         => 'required|string|max:255',
            'functionality_title' => 'required|string|max:255',
            'description'         => 'nullable|string',
            'priority'            => 'required|in:low,medium,high,critical',
            'assigned_to'         => 'nullable|exists:users,id',
            'start_date'          => 'nullable|date',
            'deadline'            => 'nullable|date',
            'status'              => 'required|in:pending,in_progress,testing,completed,blocked',
            'progress_percent'    => 'nullable|integer|min:0|max:100',
        ]);

        if ($data['status'] === 'completed') {
            $data['progress_percent'] = 100;
            if (!$module->completed_at) {
                $data['completed_at'] = now();
            }
        } else {
            $data['completed_at'] = null;
        }

        $module->update($data);

        if (!empty($module->assigned_to)) {
            $taskStatus = match ($module->status) {
                'in_progress', 'testing' => 'In Progress',
                'completed'              => 'Complete',
                'blocked'                => 'Hold',
                default                  => null,
            };
            $task = $this->syncLinkedTask(
                $project,
                'dev_module',
                $module->id,
                "[{$module->module_name}] {$module->functionality_title}",
                $module->description,
                (int)$module->assigned_to,
                $module->start_date,
                $module->deadline,
                $module->task_id,
                $taskStatus
            );
            if (!$module->task_id) {
                $module->task_id = $task->id;
                $module->save();
            }
        }

        return back()->with('success', 'Module plan updated successfully!')->with('active_tab', 'modules');
    }

    public function destroyDevModule(Project $project, ProjectDevModule $module)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $module->project_id !== $project->id) abort(403);

        ProjectTestCase::where('module_id', $module->id)->update(['module_id' => null]);
        $module->delete();

        return back()->with('success', 'Module functionality deleted!')->with('active_tab', 'modules');
    }

    public function assignDevModuleTask(Request $request, Project $project, ProjectDevModule $module)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $module->project_id !== $project->id) abort(403);

        $data = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'start_date'  => 'required|date',
            'deadline'    => 'required|date|after_or_equal:start_date',
        ]);

        $module->assigned_to = $data['assigned_to'];
        $module->start_date  = $data['start_date'];
        $module->deadline    = $data['deadline'];
        $module->save();

        $task = $this->syncLinkedTask(
            $project,
            'dev_module',
            $module->id,
            "[{$module->module_name}] {$module->functionality_title}",
            $module->description,
            (int)$data['assigned_to'],
            $data['start_date'],
            $data['deadline'],
            $module->task_id
        );

        $module->task_id = $task->id;
        $module->save();

        $empName = User::where('id', $data['assigned_to'])->value('name') ?? 'Developer';

        return back()->with('success', "Module assigned to {$empName} & synced to Task #{$task->id}!")->with('active_tab', 'modules');
    }

    /* ================================================================
       DEVELOPMENT MODULE-WISE TEST CASES CRUD
    ================================================================ */

    public function storeTestCase(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] && !$access['isMember']) abort(403);

        $data = $request->validate([
            'module_id'       => 'nullable|exists:project_dev_modules,id',
            'title'           => 'required|string|max:255',
            'preconditions'   => 'nullable|string',
            'test_steps'      => 'nullable|string',
            'expected_result' => 'nullable|string',
            'actual_result'   => 'nullable|string',
            'status'          => 'required|in:pending,passed,failed,blocked',
        ]);

        $count = ProjectTestCase::where('project_id', $project->id)->count() + 1;
        $code  = 'TC-' . str_pad((string)$count, 3, '0', STR_PAD_LEFT);

        $tc = ProjectTestCase::create([
            'project_id'      => $project->id,
            'module_id'       => $data['module_id'] ?? null,
            'auth_id'         => Auth::id(),
            'company_id'      => $project->company_id ?? Auth::user()->company_id,
            'test_case_code'  => $code,
            'title'           => $data['title'],
            'preconditions'   => $data['preconditions'] ?? null,
            'test_steps'      => $data['test_steps'] ?? null,
            'expected_result' => $data['expected_result'] ?? null,
            'actual_result'   => $data['actual_result'] ?? null,
            'status'          => $data['status'],
            'tested_by'       => $data['status'] !== 'pending' ? Auth::id() : null,
            'tested_at'       => $data['status'] !== 'pending' ? now() : null,
        ]);

        return back()->with('success', "Test Case {$tc->test_case_code} created!")->with('active_tab', 'testcases');
    }

    public function updateTestCase(Request $request, Project $project, ProjectTestCase $testCase)
    {
        $access = $this->authorizeProjectAccess($project);
        if ((!$access['canManage'] && !$access['isMember']) || $testCase->project_id !== $project->id) {
            abort(403);
        }

        $data = $request->validate([
            'module_id'       => 'nullable|exists:project_dev_modules,id',
            'title'           => 'required|string|max:255',
            'preconditions'   => 'nullable|string',
            'test_steps'      => 'nullable|string',
            'expected_result' => 'nullable|string',
            'actual_result'   => 'nullable|string',
            'status'          => 'required|in:pending,passed,failed,blocked',
        ]);

        if ($data['status'] !== 'pending') {
            $data['tested_by'] = Auth::id();
            $data['tested_at'] = now();
        }

        $testCase->update($data);

        // If QA failed and manager requested auto bug-fix task
        if ($data['status'] === 'failed' && $request->filled('bug_assign_to')) {
            $task = $this->syncLinkedTask(
                $project,
                'test_case',
                $testCase->id,
                "[Bug Fix - {$testCase->test_case_code}] {$testCase->title}",
                "Expected: {$testCase->expected_result}\nActual: {$testCase->actual_result}",
                (int)$request->bug_assign_to,
                now()->toDateString(),
                $request->bug_deadline ?: now()->addDays(2)->toDateString(),
                $testCase->task_id
            );
            $testCase->task_id = $task->id;
            $testCase->save();
        }

        return back()->with('success', "Test Case {$testCase->test_case_code} updated!")->with('active_tab', 'testcases');
    }

    public function destroyTestCase(Project $project, ProjectTestCase $testCase)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $testCase->project_id !== $project->id) abort(403);

        $testCase->delete();

        return back()->with('success', 'Test Case deleted!')->with('active_tab', 'testcases');
    }

    /* ================================================================
       MOBILE APPLICATION SCREENS, FUNCTIONALITIES & REQUIRED APIs
    ================================================================ */

    public function storeMobileScreen(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] && !$access['isMember']) abort(403);

        $data = $request->validate([
            'module_id'       => 'nullable|exists:project_dev_modules,id',
            'screen_name'     => 'required|string|max:255',
            'platform'        => 'required|in:android,ios,both',
            'functionality'   => 'nullable|string',
            'design_link'     => 'nullable|url|max:500',
            'api_method'      => 'nullable|string|max:20',
            'api_endpoint'    => 'nullable|string|max:255',
            'required_apis'   => 'nullable|string',
            'api_status'      => 'nullable|in:pending,in_progress,ready,integrated',
            'app_assigned_to' => 'nullable|exists:users,id',
            'app_deadline'    => 'nullable|date',
            'api_assigned_to' => 'nullable|exists:users,id',
            'api_deadline'    => 'nullable|date',
            'screen_status'   => 'nullable|in:pending,ui_in_progress,api_integration,testing,completed',
            'priority'        => 'required|in:low,medium,high,critical',
        ]);

        $count = ProjectMobileScreen::where('project_id', $project->id)->count() + 1;
        $code  = 'SCR-' . str_pad((string)$count, 3, '0', STR_PAD_LEFT);

        $screenStatus = $data['screen_status'] ?? 'pending';

        $screen = ProjectMobileScreen::create([
            'project_id'      => $project->id,
            'module_id'       => $data['module_id'] ?? null,
            'auth_id'         => Auth::id(),
            'company_id'      => $project->company_id ?? Auth::user()->company_id,
            'screen_code'     => $code,
            'screen_name'     => $data['screen_name'],
            'platform'        => $data['platform'],
            'functionality'   => $data['functionality'] ?? null,
            'design_link'     => $data['design_link'] ?? null,
            'api_method'      => $data['api_method'] ?? null,
            'api_endpoint'    => $data['api_endpoint'] ?? null,
            'required_apis'   => $data['required_apis'] ?? null,
            'api_status'      => $data['api_status'] ?? 'pending',
            'app_assigned_to' => $data['app_assigned_to'] ?? null,
            'app_deadline'    => $data['app_deadline'] ?? $project->deadline,
            'api_assigned_to' => $data['api_assigned_to'] ?? null,
            'api_deadline'    => $data['api_deadline'] ?? $project->deadline,
            'screen_status'   => $screenStatus,
            'priority'        => $data['priority'],
            'completed_at'    => $screenStatus === 'completed' ? now() : null,
        ]);

        $syncedTasks = [];
        if ($request->boolean('auto_create_task', true)) {
            if (!empty($screen->app_assigned_to)) {
                $desc = "Platform: " . strtoupper($screen->platform) . "\nFunctionality: " . ($screen->functionality ?: '-')
                    . ($screen->design_link ? "\nDesign Link: {$screen->design_link}" : '')
                    . ($screen->required_apis ? "\nRequired APIs: {$screen->required_apis}" : '');
                $appTask = $this->syncLinkedTask(
                    $project,
                    'mobile_screen_app',
                    $screen->id,
                    "[Mobile Screen - {$screen->screen_code}] {$screen->screen_name}",
                    $desc,
                    (int)$screen->app_assigned_to,
                    now()->toDateString(),
                    $screen->app_deadline
                );
                $screen->app_task_id = $appTask->id;
                $syncedTasks[] = "App Task #{$appTask->id}";
            }

            if (!empty($screen->api_assigned_to)) {
                $apiDesc = "Screen: {$screen->screen_name} ({$screen->screen_code})"
                    . ($screen->api_method || $screen->api_endpoint ? "\nEndpoint: {$screen->api_method} {$screen->api_endpoint}" : '')
                    . ($screen->required_apis ? "\nRequired APIs:\n{$screen->required_apis}" : '');
                $apiTask = $this->syncLinkedTask(
                    $project,
                    'mobile_screen_api',
                    $screen->id,
                    "[Required API - {$screen->screen_code}] {$screen->screen_name}",
                    $apiDesc,
                    (int)$screen->api_assigned_to,
                    now()->toDateString(),
                    $screen->api_deadline
                );
                $screen->api_task_id = $apiTask->id;
                $syncedTasks[] = "API Task #{$apiTask->id}";
            }

            if (!empty($syncedTasks)) {
                $screen->save();
            }
        }

        $msg = "Mobile Screen {$screen->screen_code} ({$screen->screen_name}) added!";
        if (!empty($syncedTasks)) {
            $msg .= ' Auto-synced: ' . implode(', ', $syncedTasks);
        }

        return back()->with('success', $msg)->with('active_tab', 'mobile_screens');
    }

    public function updateMobileScreen(Request $request, Project $project, ProjectMobileScreen $screen)
    {
        $access = $this->authorizeProjectAccess($project);
        $isAssignedDev = (int)$screen->app_assigned_to === (int)Auth::id() || (int)$screen->api_assigned_to === (int)Auth::id();
        if ((!$access['canManage'] && !$isAssignedDev) || $screen->project_id !== $project->id) {
            abort(403);
        }

        $data = $request->validate([
            'module_id'       => 'nullable|exists:project_dev_modules,id',
            'screen_name'     => 'required|string|max:255',
            'platform'        => 'required|in:android,ios,both',
            'functionality'   => 'nullable|string',
            'design_link'     => 'nullable|url|max:500',
            'api_method'      => 'nullable|string|max:20',
            'api_endpoint'    => 'nullable|string|max:255',
            'required_apis'   => 'nullable|string',
            'api_status'      => 'required|in:pending,in_progress,ready,integrated',
            'app_assigned_to' => 'nullable|exists:users,id',
            'app_deadline'    => 'nullable|date',
            'api_assigned_to' => 'nullable|exists:users,id',
            'api_deadline'    => 'nullable|date',
            'screen_status'   => 'required|in:pending,ui_in_progress,api_integration,testing,completed',
            'priority'        => 'required|in:low,medium,high,critical',
        ]);

        if ($data['screen_status'] === 'completed') {
            $data['completed_at'] = $screen->completed_at ?? now();
        } else {
            $data['completed_at'] = null;
        }

        $screen->update($data);

        // Keep App Developer Task synced
        if (!empty($screen->app_assigned_to)) {
            $appTaskStatus = match ($screen->screen_status) {
                'ui_in_progress', 'api_integration', 'testing' => 'In Progress',
                'completed' => 'Complete',
                default     => null,
            };
            $appTask = $this->syncLinkedTask(
                $project,
                'mobile_screen_app',
                $screen->id,
                "[Mobile Screen - {$screen->screen_code}] {$screen->screen_name}",
                $screen->functionality ?: $screen->screen_name,
                (int)$screen->app_assigned_to,
                now()->toDateString(),
                $screen->app_deadline,
                $screen->app_task_id,
                $appTaskStatus
            );
            if (!$screen->app_task_id) {
                $screen->app_task_id = $appTask->id;
                $screen->save();
            }
        }

        // Keep Backend API Developer Task synced
        if (!empty($screen->api_assigned_to)) {
            $apiTaskStatus = match ($screen->api_status) {
                'in_progress'          => 'In Progress',
                'ready', 'integrated'  => 'Complete',
                default                => null,
            };
            $apiTask = $this->syncLinkedTask(
                $project,
                'mobile_screen_api',
                $screen->id,
                "[Required API - {$screen->screen_code}] {$screen->screen_name}",
                trim(($screen->api_method ? $screen->api_method . ' ' : '') . ($screen->api_endpoint ?? '') . "\n" . ($screen->required_apis ?? '')),
                (int)$screen->api_assigned_to,
                now()->toDateString(),
                $screen->api_deadline,
                $screen->api_task_id,
                $apiTaskStatus
            );
            if (!$screen->api_task_id) {
                $screen->api_task_id = $apiTask->id;
                $screen->save();
            }
        }

        return back()->with('success', "Mobile Screen {$screen->screen_code} updated!")->with('active_tab', 'mobile_screens');
    }

    public function destroyMobileScreen(Project $project, ProjectMobileScreen $screen)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $screen->project_id !== $project->id) abort(403);

        $screen->delete();

        return back()->with('success', 'Mobile Screen deleted!')->with('active_tab', 'mobile_screens');
    }

    /**
     * 1-Click Assign Mobile Screen Task (App UI Developer AND/OR Required API Backend Developer).
     */
    public function assignMobileScreenTask(Request $request, Project $project, ProjectMobileScreen $screen)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManage'] || $screen->project_id !== $project->id) abort(403);

        $data = $request->validate([
            'assign_scope'    => 'required|in:app,api,both',
            'app_assigned_to' => 'nullable|exists:users,id|required_if:assign_scope,app,both',
            'app_start_date'  => 'nullable|date',
            'app_deadline'    => 'nullable|date',
            'api_assigned_to' => 'nullable|exists:users,id|required_if:assign_scope,api,both',
            'api_start_date'  => 'nullable|date',
            'api_deadline'    => 'nullable|date',
        ]);

        $messages = [];

        if (in_array($data['assign_scope'], ['app', 'both']) && !empty($data['app_assigned_to'])) {
            $screen->app_assigned_to = $data['app_assigned_to'];
            $screen->app_deadline    = $data['app_deadline'] ?? $screen->app_deadline ?? $project->deadline;

            $desc = "Platform: " . strtoupper($screen->platform) . "\nFunctionality: " . ($screen->functionality ?: '-')
                . ($screen->design_link ? "\nDesign Link: {$screen->design_link}" : '')
                . ($screen->required_apis ? "\nRequired APIs: {$screen->required_apis}" : '');

            $appTask = $this->syncLinkedTask(
                $project,
                'mobile_screen_app',
                $screen->id,
                "[Mobile Screen - {$screen->screen_code}] {$screen->screen_name}",
                $desc,
                (int)$data['app_assigned_to'],
                $data['app_start_date'] ?? now()->toDateString(),
                $screen->app_deadline,
                $screen->app_task_id
            );
            $screen->app_task_id = $appTask->id;
            $devName = User::where('id', $data['app_assigned_to'])->value('name') ?? 'App Dev';
            $messages[] = "App Screen assigned to {$devName} (Task #{$appTask->id})";
        }

        if (in_array($data['assign_scope'], ['api', 'both']) && !empty($data['api_assigned_to'])) {
            $screen->api_assigned_to = $data['api_assigned_to'];
            $screen->api_deadline    = $data['api_deadline'] ?? $screen->api_deadline ?? $project->deadline;

            $apiDesc = "Screen: {$screen->screen_name} ({$screen->screen_code})"
                . ($screen->api_method || $screen->api_endpoint ? "\nEndpoint: {$screen->api_method} {$screen->api_endpoint}" : '')
                . ($screen->required_apis ? "\nRequired APIs:\n{$screen->required_apis}" : '');

            $apiTask = $this->syncLinkedTask(
                $project,
                'mobile_screen_api',
                $screen->id,
                "[Required API - {$screen->screen_code}] {$screen->screen_name}",
                $apiDesc,
                (int)$data['api_assigned_to'],
                $data['api_start_date'] ?? now()->toDateString(),
                $screen->api_deadline,
                $screen->api_task_id
            );
            $screen->api_task_id = $apiTask->id;
            $devName = User::where('id', $data['api_assigned_to'])->value('name') ?? 'API Dev';
            $messages[] = "Required API assigned to {$devName} (Task #{$apiTask->id})";
        }

        $screen->save();

        return back()->with('success', implode(' • ', $messages))->with('active_tab', 'mobile_screens');
    }

    /* ================================================================
       PROJECT BRAND KIT (LOGO, COLOR COMBINATIONS, FONTS, GUIDELINES)
    ================================================================ */

    public function updateBranding(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canEditBrand']) abort(403, 'You do not have permission to edit Project Brand Kit.');

        $request->validate([
            'project_logo'      => 'nullable|image|mimes:png,jpg,jpeg,webp,svg,gif|max:10240',
            'project_logo_dark' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg,gif|max:10240',
            'brand_fonts'       => 'nullable|string|max:255',
            'brand_guidelines'  => 'nullable|string',
            'color_names'       => 'nullable|array',
            'color_hexes'       => 'nullable|array',
            'color_usages'      => 'nullable|array',
        ]);

        $dir = public_path('uploads/project_logos');
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        if ($request->hasFile('project_logo')) {
            $file = $request->file('project_logo');
            $filename = 'logo_' . $project->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $project->project_logo = 'uploads/project_logos/' . $filename;
        }

        if ($request->hasFile('project_logo_dark')) {
            $file = $request->file('project_logo_dark');
            $filename = 'logo_alt_' . $project->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $project->project_logo_dark = 'uploads/project_logos/' . $filename;
        }

        // Build structured color palette combinations
        $names  = $request->input('color_names', []);
        $hexes  = $request->input('color_hexes', []);
        $usages = $request->input('color_usages', []);

        $colors = [];
        foreach ($hexes as $idx => $hex) {
            $cleanHex = strtoupper(trim((string)$hex));
            if ($cleanHex === '') continue;
            if (!str_starts_with($cleanHex, '#')) {
                $cleanHex = '#' . $cleanHex;
            }
            if (!preg_match('/^#([A-F0-9]{3}|[A-F0-9]{6}|[A-F0-9]{8})$/', $cleanHex)) {
                continue;
            }
            $colors[] = [
                'name'  => trim((string)($names[$idx] ?? 'Color ' . ($idx + 1))) ?: 'Color ' . ($idx + 1),
                'hex'   => $cleanHex,
                'usage' => trim((string)($usages[$idx] ?? '')),
            ];
        }

        $project->brand_colors     = $colors;
        $project->brand_fonts      = $request->input('brand_fonts');
        $project->brand_guidelines = $request->input('brand_guidelines');
        $project->save();

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'projects',
            'table_id'    => $project->id,
            'operation'   => 'branding_update',
            'description' => 'Updated Brand Kit (Logo & ' . count($colors) . ' color codes) for ' . $project->project_name,
        ]);

        return back()->with('success', 'Project Logo, Color Palette & Brand Info saved successfully!')->with('active_tab', 'branding');
    }

    /* ================================================================
       WHATSAPP-STYLE PROJECT TEAM CHAT (ACTIVE MEMBERS ONLY + ZERO DATA LOSS)
    ================================================================ */

    private function resolveChatFilePath(?string $storedPath): ?string
    {
        if (!$storedPath) {
            return null;
        }
        $privatePath = storage_path('app/' . ltrim($storedPath, '/'));
        if (file_exists($privatePath)) {
            return $privatePath;
        }
        $publicPath = public_path(ltrim($storedPath, '/'));
        if (file_exists($publicPath)) {
            return $publicPath;
        }
        return null;
    }

    private function computeTickStatus(ProjectMessage $m): string
    {
        $receipts = $m->relationLoaded('receipts') ? $m->receipts : $m->receipts()->get();
        if ($receipts->isEmpty()) {
            return 'sent';
        }
        $total = $receipts->count();
        $readCount = $receipts->whereNotNull('read_at')->count();
        $deliveredCount = $receipts->whereNotNull('delivered_at')->count();

        if ($readCount >= $total) {
            return 'read'; // Blue double-tick (all read)
        }
        if ($readCount > 0 || $deliveredCount > 0) {
            return 'delivered'; // Grey double-tick (delivered to at least one recipient)
        }
        return 'sent'; // Single grey tick
    }

    private function buildDeletedLabel(ProjectMessage $m, int $authId): string
    {
        if (!$m->deleted_for_everyone) {
            return '';
        }
        $delTime = $m->deleted_at ? $m->deleted_at->format('d M, h:i A') : '';
        if ((int)$m->deleted_by === $authId) {
            return 'You deleted this message' . ($delTime ? " ({$delTime})" : '');
        }
        $deleter = $m->deletedByUser;
        if ($deleter && $deleter->is_admin === 'ADM') {
            return "This message was removed by Admin ({$deleter->name})" . ($delTime ? " • {$delTime}" : '');
        }
        $name = $deleter ? $deleter->name : 'Sender';
        return "This message was deleted by {$name}" . ($delTime ? " • {$delTime}" : '');
    }

    private function formatChatMessage(ProjectMessage $m, array $activeMemberIds, int $authId): array
    {
        $sender = $m->sender;
        $isActive = !$sender
            || $sender->is_admin === 'ADM'
            || in_array((int)$m->sender_id, $activeMemberIds, true)
            || (int)$m->project?->auth_id === (int)$m->sender_id;

        $img = asset('assets/images/dummy-user.png');
        if ($sender && $sender->image && file_exists(public_path('uploads/employees/' . $sender->image))) {
            $img = asset('uploads/employees/' . $sender->image);
        }

        $isDeletedAll = (bool)$m->deleted_for_everyone;
        $hasAttachment = !$isDeletedAll && !empty($m->attachment);
        $secureUrl = $hasAttachment ? route('projects.chat.file', [$m->project_id, $m->id]) : null;
        $ext = ($hasAttachment && $m->attachment_name) ? strtolower(pathinfo($m->attachment_name, PATHINFO_EXTENSION)) : '';

        $isAdmin = Auth::user()?->is_admin === 'ADM';
        $isClientViewer = Auth::user()?->is_admin === 'CLI';
        $isMine  = (int)$m->sender_id === $authId;
        $channel = $m->chat_channel ?: 'team';
        // Admin can delete ANY message/file for everyone; Employee/Client can delete ONLY their own text-only message for everyone (files are Admin-only!)
        $canDeleteEveryone = !$isDeletedAll && ($isAdmin || ($isMine && !$hasAttachment));
        $canForward = !$isDeletedAll && !$isClientViewer && $channel === 'client';

        return [
            'id'                        => $m->id,
            'chat_channel'              => $channel,
            'sender_id'                 => (int)$m->sender_id,
            'sender_name'               => $sender->name ?? 'User #' . $m->sender_id,
            'sender_role'               => optional($sender?->role)->role_name ?? ($sender?->is_admin === 'ADM' ? 'Admin' : ($sender?->is_admin === 'CLI' ? 'Client' : 'Employee')),
            'sender_avatar'             => $img,
            'is_mine'                   => $isMine,
            'is_active_member'          => $isActive,
            'is_former_member'          => !$isActive && ($sender?->is_admin !== 'CLI'),
            'message'                   => $isDeletedAll ? null : $m->message,
            'attachment'                => $secureUrl,
            'attachment_url'            => $secureUrl,
            'attachment_name'           => $isDeletedAll ? null : $m->attachment_name,
            'attachment_type'           => $isDeletedAll ? null : $m->attachment_type,
            'attachment_ext'            => $ext,
            'is_image'                  => $hasAttachment && $m->attachment_type === 'image',
            'has_attachment'            => $hasAttachment,
            'deleted_for_everyone'      => $isDeletedAll,
            'deleted_label'             => $this->buildDeletedLabel($m, $authId),
            'tick_status'               => $this->computeTickStatus($m),
            'can_delete_everyone'       => $canDeleteEveryone,
            'can_delete_for_everyone'   => $canDeleteEveryone,
            'can_delete_me'             => true,
            'can_forward'               => $canForward,
            'forwarded_from_id'         => $m->forwarded_from_id,
            'forwarded_from_channel'    => $m->forwarded_from_channel,
            'forwarded_original_sender' => $m->forwarded_original_sender,
            'date_label'                => $m->created_at ? ($m->created_at->isToday() ? 'Today' : ($m->created_at->isYesterday() ? 'Yesterday' : $m->created_at->format('d M Y'))) : '',
            'time_label'                => $m->created_at ? $m->created_at->format('h:i A') : '',
        ];
    }

    private function canAccessChannel(array $access, string $channel): bool
    {
        return $channel === 'client' ? !empty($access['canAccessClientChat']) : !empty($access['canAccessChat']);
    }

    private function resolveClientChatRecipients(Project $project, int $excludeUserId): array
    {
        $adminIds = User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->toArray();
        $explicitIds = is_array($project->client_chat_member_ids) ? array_map('intval', $project->client_chat_member_ids) : [];
        $rolePermRoleIds = Permission::where('project_client_chat_access', 2)->pluck('role_id')->all();
        $memberAuthIds = !empty($rolePermRoleIds)
            ? $project->members()->whereIn('users.role_id', $rolePermRoleIds)->pluck('users.id')->map(fn($id) => (int)$id)->toArray()
            : [];

        return collect($adminIds)
            ->merge($explicitIds)
            ->merge($memberAuthIds)
            ->push((int)$project->client_id)
            ->filter(fn($id) => $id > 0 && $id !== $excludeUserId)
            ->unique()
            ->values()
            ->all();
    }

    public function fetchChatMessages(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = $request->query('channel') === 'client' ? 'client' : 'team';

        if (!$this->canAccessChannel($access, $channel)) {
            return response()->json(['success' => false, 'message' => 'You do not have permission for this chat channel.'], 403);
        }

        $authId = (int)Auth::id();
        $afterId = (int)$request->query('after_id', 0);
        $now = now();

        $activeMemberIds = $project->members()->pluck('users.id')->map(fn($id) => (int)$id)->toArray();

        $channelQuery = ProjectMessage::with(['sender.role', 'deletedByUser', 'project', 'receipts'])
            ->where('project_id', $project->id);
        if ($channel === 'client') {
            $channelQuery->where('chat_channel', 'client');
        } else {
            $channelQuery->where(function ($q) {
                $q->where('chat_channel', 'team')->orWhereNull('chat_channel');
            });
        }

        $allProjectMessages = $channelQuery
            ->orderBy('id')
            ->get()
            ->reject(function ($m) use ($authId) {
                $hiddenFor = is_array($m->deleted_for_users) ? array_map('intval', $m->deleted_for_users) : [];
                return in_array($authId, $hiddenFor, true);
            })
            ->values();

        $channelMsgIds = $allProjectMessages->pluck('id')->all();
        if (!empty($channelMsgIds)) {
            ProjectMessageReceipt::whereIn('message_id', $channelMsgIds)
                ->where('user_id', $authId)
                ->whereNull('delivered_at')
                ->update(['delivered_at' => $now]);

            ProjectMessageReceipt::whereIn('message_id', $channelMsgIds)
                ->where('user_id', $authId)
                ->whereNull('read_at')
                ->update(['read_at' => $now, 'delivered_at' => DB::raw('COALESCE(delivered_at, NOW())')]);
        }

        // Sync legacy read_by column too
        foreach ($allProjectMessages as $m) {
            $readBy = is_array($m->read_by) ? array_map('intval', $m->read_by) : [];
            if (!in_array($authId, $readBy, true)) {
                $readBy[] = $authId;
                $m->read_by = array_values(array_unique($readBy));
                $m->save();
            }
        }

        // Auto-mark matching project chat bell notifications as read so badge count drops immediately!
        try {
            $notifType = $channel === 'client' ? 'project_client_chat' : 'project_chat';
            DB::table('notifications')
                ->where('receiver_id', $authId)
                ->where('is_read', 0)
                ->where('type', $notifType)
                ->where(function ($q) use ($project) {
                    $q->where('source', 'like', '/project-chats?project_id=' . $project->id . '%')
                      ->orWhere('source', 'like', '/projects/' . $project->id . '/workspace%');
                })
                ->update(['is_read' => 1, 'updated_at' => now()]);
        } catch (\Throwable $e) {
        }

        $newMessages = $afterId > 0
            ? $allProjectMessages->where('id', '>', $afterId)->values()
            : $allProjectMessages;

        $formatted = $newMessages->map(fn($m) => $this->formatChatMessage($m, $activeMemberIds, $authId))->values();

        $tickUpdates = [];
        $deletedUpdates = [];
        foreach ($allProjectMessages as $pm) {
            if ((int)$pm->sender_id === $authId && !$pm->deleted_for_everyone) {
                $tickUpdates[$pm->id] = $this->computeTickStatus($pm);
            }
            if ($pm->deleted_for_everyone) {
                $deletedUpdates[$pm->id] = $this->buildDeletedLabel($pm, $authId);
            }
        }

        return response()->json([
            'success'         => true,
            'channel'         => $channel,
            'messages'        => $formatted,
            'tick_updates'    => $tickUpdates,
            'deleted_updates' => $deletedUpdates,
            'existing_ids'    => $allProjectMessages->pluck('id')->values(),
        ]);
    }

    public function sendChatMessage(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = ($request->input('channel') === 'client' || $request->query('channel') === 'client') ? 'client' : 'team';

        if (!$this->canAccessChannel($access, $channel)) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to send messages in this channel.'], 403);
        }

        $request->validate([
            'message'    => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg,mp4,mov,avi,webm,pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,zip,rar,psd,ai|max:30720',
        ]);

        if (!trim((string)$request->input('message', '')) && !$request->hasFile('attachment')) {
            return response()->json(['success' => false, 'message' => 'Please enter a message or attach a file.'], 422);
        }

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $origName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $origName);

            $dir = storage_path('app/private/project_chat');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $file->move($dir, $filename);

            $attachmentPath = 'private/project_chat/' . $filename;
            $attachmentName = $origName;
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
                $attachmentType = 'image';
            } elseif (in_array($ext, ['mp4', 'mov', 'avi', 'webm'])) {
                $attachmentType = 'video';
            } elseif ($ext === 'pdf') {
                $attachmentType = 'pdf';
            } elseif (in_array($ext, ['doc', 'docx', 'txt', 'csv'])) {
                $attachmentType = 'doc';
            } else {
                $attachmentType = 'file';
            }
        }

        $authUser = Auth::user();
        $msg = ProjectMessage::create([
            'project_id'      => $project->id,
            'chat_channel'    => $channel,
            'sender_id'       => $authUser->id,
            'message'         => trim((string)$request->input('message', '')) ?: null,
            'attachment'      => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
            'read_by'         => [(int)$authUser->id],
        ]);

        $activeMemberIds = $project->members()->pluck('users.id')->map(fn($id) => (int)$id)->toArray();

        if ($channel === 'client') {
            $recipientIds = collect($this->resolveClientChatRecipients($project, (int)$authUser->id));
            $notifTitle = '🤝 [Client Chat] ' . $project->project_name . ' — ' . $authUser->name;
            $notifSource = '/project-chats?project_id=' . $project->id . '&channel=client';
        } else {
            $adminIds = User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->toArray();
            $recipientIds = collect($activeMemberIds)
                ->merge($adminIds)
                ->push((int)$project->auth_id)
                ->filter(fn($id) => $id > 0 && $id !== (int)$authUser->id)
                ->unique()
                ->values();
            $notifTitle = '💬 ' . $project->project_name . ' — ' . $authUser->name;
            $notifSource = '/project-chats?project_id=' . $project->id . '&channel=team';
        }

        $preview = $msg->message
            ? \Illuminate\Support\Str::limit($msg->message, 120)
            : ('📎 Shared file: ' . $attachmentName);

        $notifRows = [];
        $receiptRows = [];
        $now = now();
        foreach ($recipientIds as $rid) {
            $receiptRows[] = [
                'message_id'   => $msg->id,
                'project_id'   => $project->id,
                'user_id'      => $rid,
                'delivered_at' => null,
                'read_at'      => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
            $notifRows[] = [
                'auth_id'     => $authUser->id,
                'receiver_id' => $rid,
                'company_id'  => $project->company_id ?? $authUser->company_id,
                'title'       => $notifTitle,
                'message'     => $preview,
                'type'        => $channel === 'client' ? 'project_client_chat' : 'project_chat',
                'source'      => $notifSource,
                'is_read'     => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        if (!empty($receiptRows)) {
            ProjectMessageReceipt::insert($receiptRows);
        }
        if (!empty($notifRows)) {
            try {
                DB::table('notifications')->insert($notifRows);
            } catch (\Throwable $e) {
            }
            RealtimeNotificationService::pushToUsers(
                $recipientIds->all(),
                $notifTitle,
                $preview,
                $channel === 'client' ? 'project_client_chat' : 'project_chat',
                $notifSource
            );
        }

        $msg->load(['sender.role', 'project', 'receipts']);

        return response()->json([
            'success' => true,
            'message' => $this->formatChatMessage($msg, $activeMemberIds, (int)$authUser->id),
        ]);
    }

    /**
     * Forward a Client Chat message (text &/or attachment) into the Project's Employee Team Group!
     */
    public function forwardChatMessage(Request $request, Project $project, ProjectMessage $message)
    {
        $access = $this->authorizeProjectAccess($project);
        if (
            !$access['canForwardClientChat']
            || (int)$message->project_id !== (int)$project->id
            || ($message->chat_channel ?: 'team') !== 'client'
            || $message->deleted_for_everyone
        ) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to forward this client chat message.'], 403);
        }

        $note = trim((string)$request->input('forward_note', ''));
        $origText = trim((string)($message->message ?? ''));
        $combinedMessage = $origText;
        if ($note !== '') {
            $combinedMessage = $origText !== '' ? ($origText . "\n\n📌 Team Note: " . $note) : ("📌 Team Note: " . $note);
        }

        $authUser = Auth::user();
        $origSenderName = $message->sender->name ?? 'Client';

        $forwarded = ProjectMessage::create([
            'project_id'                => $project->id,
            'chat_channel'              => 'team',
            'forwarded_from_id'         => $message->id,
            'forwarded_from_channel'    => 'client',
            'forwarded_by'              => $authUser->id,
            'forwarded_original_sender' => $origSenderName,
            'sender_id'                 => $authUser->id,
            'message'                   => $combinedMessage ?: null,
            'attachment'                => $message->attachment,
            'attachment_name'           => $message->attachment_name,
            'attachment_type'           => $message->attachment_type,
            'read_by'                   => [(int)$authUser->id],
        ]);

        // Notify assigned project employees + Admins
        $activeMemberIds = $project->members()->pluck('users.id')->map(fn($id) => (int)$id)->toArray();
        $adminIds = User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->toArray();
        $recipientIds = collect($activeMemberIds)
            ->merge($adminIds)
            ->push((int)$project->auth_id)
            ->filter(fn($id) => $id > 0 && $id !== (int)$authUser->id)
            ->unique()
            ->values();

        $preview = $forwarded->message
            ? \Illuminate\Support\Str::limit($forwarded->message, 120)
            : ('📎 Forwarded client file: ' . $forwarded->attachment_name);

        $now = now();
        $receiptRows = [];
        $notifRows = [];
        foreach ($recipientIds as $rid) {
            $receiptRows[] = [
                'message_id'   => $forwarded->id,
                'project_id'   => $project->id,
                'user_id'      => $rid,
                'delivered_at' => null,
                'read_at'      => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
            $notifRows[] = [
                'auth_id'     => $authUser->id,
                'receiver_id' => $rid,
                'company_id'  => $project->company_id ?? $authUser->company_id,
                'title'       => '↪ Forwarded from Client — ' . $project->project_name,
                'message'     => $preview,
                'type'        => 'project_chat',
                'source'      => '/project-chats?project_id=' . $project->id . '&channel=team',
                'is_read'     => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        if (!empty($receiptRows)) {
            ProjectMessageReceipt::insert($receiptRows);
        }
        if (!empty($notifRows)) {
            try {
                DB::table('notifications')->insert($notifRows);
            } catch (\Throwable $e) {
            }
            RealtimeNotificationService::pushToUsers(
                $recipientIds->all(),
                '↪ Forwarded from Client — ' . $project->project_name,
                $preview,
                'project_chat',
                '/project-chats?project_id=' . $project->id . '&channel=team'
            );
        }

        $forwarded->load(['sender.role', 'project', 'receipts']);

        return response()->json([
            'success' => true,
            'message' => $this->formatChatMessage($forwarded, $activeMemberIds, (int)$authUser->id),
            'notice'  => 'Message forwarded to the project\'s Assigned Employee Team Group!',
        ]);
    }

    /**
     * Save per-project authorized employees who can participate in Client Chat on this project.
     */
    public function updateClientChatMembers(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canManageClientChatMembers']) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'client_chat_member_ids'   => 'nullable|array',
            'client_chat_member_ids.*' => 'exists:users,id',
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['client_chat_member_ids'] ?? [])));
        $project->client_chat_member_ids = !empty($ids) ? $ids : null;
        $project->save();

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'projects',
            'table_id'    => $project->id,
            'operation'   => 'update',
            'description' => 'Updated Client Chat authorized employees for ' . $project->project_name,
        ]);

        return back()->with('success', 'Client Chat authorized members updated for this project!')->with('active_tab', 'client_chat');
    }

    /**
     * Serve chat file INLINE ONLY from private storage (blocks direct download & unassigned users).
     */
    public function serveChatFile(Project $project, ProjectMessage $message)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = $message->chat_channel ?: 'team';
        if (!$this->canAccessChannel($access, $channel) || (int)$message->project_id !== (int)$project->id) {
            abort(403, 'Unauthorized');
        }

        $fullPath = $this->resolveChatFilePath($message->attachment);
        if (!$fullPath || !file_exists($fullPath)) {
            abort(404, 'File not found');
        }

        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
        $safeName = preg_replace('/[^A-Za-z0-9._ -]/', '_', $message->attachment_name ?: basename($fullPath));

        if (request()->has('download') || request()->query('download') == 1) {
            return response()->download($fullPath, $safeName);
        }

        return response()->file($fullPath, [
            'Content-Type'           => $mime,
            'Content-Disposition'    => 'inline; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control'          => 'no-store, no-cache, must-revalidate, private',
            'Pragma'                 => 'no-cache',
        ]);
    }

    /**
     * In-App Protected Document / Image / PDF Viewer Payload (opens inside software WITHOUT downloading!).
     */
    public function previewChatDocument(Project $project, ProjectMessage $message)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = $message->chat_channel ?: 'team';
        if (!$this->canAccessChannel($access, $channel) || (int)$message->project_id !== (int)$project->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $fullPath = $this->resolveChatFilePath($message->attachment);
        if (!$fullPath || !file_exists($fullPath)) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        $fileName = $message->attachment_name ?: basename($fullPath);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $fileUrl = route('projects.chat.file', [$project->id, $message->id]);
        $downloadUrl = route('projects.chat.file', [$project->id, $message->id]) . '?download=1';
        $viewerUser = Auth::user();
        $watermark = ($viewerUser->name ?? 'User') . ' • ' . ($viewerUser->email ?? '') . ' • ' . now()->format('d M Y h:i A');

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            return response()->json([
                'success'      => true,
                'mode'         => 'image',
                'name'         => $fileName,
                'file_url'     => $fileUrl,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        if ($ext === 'pdf') {
            return response()->json([
                'success'      => true,
                'mode'         => 'pdf',
                'name'         => $fileName,
                'file_url'     => $fileUrl,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        if (in_array($ext, ['mp4', 'mov', 'avi', 'webm'])) {
            return response()->json([
                'success'      => true,
                'mode'         => 'video',
                'name'         => $fileName,
                'file_url'     => $fileUrl,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        if ($ext === 'docx') {
            $html = $this->extractDocxHtml($fullPath);
            return response()->json([
                'success'      => true,
                'mode'         => 'html',
                'name'         => $fileName,
                'html'         => $html,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        if (in_array($ext, ['txt', 'csv', 'json', 'log'])) {
            $raw = file_get_contents($fullPath);
            $html = '<pre style="white-space:pre-wrap; font-family:inherit; font-size:13.5px; margin:0;">' . e($raw) . '</pre>';
            return response()->json([
                'success'      => true,
                'mode'         => 'html',
                'name'         => $fileName,
                'html'         => $html,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        if ($ext === 'doc') {
            // Extract readable UTF-8 / ASCII text strings from legacy binary .doc without downloading
            $raw = file_get_contents($fullPath);
            $clean = preg_replace('/[^\x20-\x7E\r\n\t]/', ' ', $raw);
            $clean = preg_replace('/\s{3,}/', "\n", trim($clean));
            $html = '<div style="white-space:pre-wrap; font-size:13.5px;">' . e(\Illuminate\Support\Str::limit($clean, 25000)) . '</div>';
            return response()->json([
                'success'      => true,
                'mode'         => 'html',
                'name'         => $fileName,
                'html'         => $html,
                'download_url' => $downloadUrl,
                'watermark'    => $watermark,
            ]);
        }

        return response()->json([
            'success'      => true,
            'mode'         => 'file',
            'name'         => $fileName,
            'file_url'     => $fileUrl,
            'download_url' => $downloadUrl,
            'watermark'    => $watermark,
        ]);
    }

    /**
     * Safely extract DOCX paragraphs & tables into clean HTML using native PHP ZipArchive + DOMDocument.
     */
    private function extractDocxHtml(string $filePath): string
    {
        if (!class_exists(\ZipArchive::class)) {
            return '<div class="text-muted">DOCX preview unavailable on this PHP build.</div>';
        }
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return '<div class="text-muted">Unable to open DOCX document.</div>';
        }
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xml) {
            return '<div class="text-muted">Empty DOCX document.</div>';
        }

        $dom = new \DOMDocument();
        @$dom->loadXML($xml);
        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $html = '<div class="docx-render" style="line-height:1.7; font-size:14px; color:#1e293b;">';
        $bodyNodes = $xpath->query('//w:body/*');
        foreach ($bodyNodes as $node) {
            if ($node->localName === 'p') {
                $pText = '';
                foreach ($xpath->query('.//w:t', $node) as $tNode) {
                    $pText .= $tNode->textContent;
                }
                if (trim($pText) !== '') {
                    $html .= '<p class="mb-2">' . e($pText) . '</p>';
                }
            } elseif ($node->localName === 'tbl') {
                $html .= '<div class="table-responsive my-3"><table class="table table-bordered table-sm">';
                foreach ($xpath->query('.//w:tr', $node) as $tr) {
                    $html .= '<tr>';
                    foreach ($xpath->query('.//w:tc', $tr) as $tc) {
                        $cellText = '';
                        foreach ($xpath->query('.//w:t', $tc) as $ct) {
                            $cellText .= $ct->textContent;
                        }
                        $html .= '<td>' . e(trim($cellText)) . '</td>';
                    }
                    $html .= '</tr>';
                }
                $html .= '</table></div>';
            }
        }
        $html .= '</div>';
        return $html;
    }

    /**
     * WhatsApp-Style Message Info: Read By (with timestamp), Delivered To (with timestamp) & Pending!
     */
    public function messageInfo(Project $project, ProjectMessage $message)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = $message->chat_channel ?: 'team';
        if (!$this->canAccessChannel($access, $channel) || (int)$message->project_id !== (int)$project->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $receipts = ProjectMessageReceipt::with(['user.role'])
            ->where('message_id', $message->id)
            ->orderByDesc('read_at')
            ->orderByDesc('delivered_at')
            ->get();

        $readBy = [];
        $deliveredTo = [];
        $pending = [];

        foreach ($receipts as $r) {
            $u = $r->user;
            if (!$u) continue;

            $img = asset('assets/images/dummy-user.png');
            if ($u->image && file_exists(public_path('uploads/employees/' . $u->image))) {
                $img = asset('uploads/employees/' . $u->image);
            }

            $entry = [
                'user_id'      => $u->id,
                'name'         => $u->name,
                'role'         => optional($u->role)->role_name ?? ($u->is_admin === 'ADM' ? 'Admin' : 'Employee'),
                'avatar'       => $img,
                'delivered_at' => $r->delivered_at ? $r->delivered_at->format('d M Y, h:i A') : null,
                'read_at'      => $r->read_at ? $r->read_at->format('d M Y, h:i A') : null,
            ];

            if ($r->read_at) {
                $readBy[] = $entry;
            } elseif ($r->delivered_at) {
                $deliveredTo[] = $entry;
            } else {
                $pending[] = $entry;
            }
        }

        return response()->json([
            'success'      => true,
            'message_text' => $message->message,
            'attachment'   => $message->attachment_name,
            'sent_at'      => $message->created_at ? $message->created_at->format('d M Y, h:i A') : '',
            'sender_name'  => $message->sender->name ?? 'User',
            'tick_status'  => $this->computeTickStatus($message),
            'read_by'      => $readBy,
            'delivered_to' => $deliveredTo,
            'pending'      => $pending,
        ]);
    }

    /**
     * WhatsApp-style Delete: "Delete for Me" OR "Delete for Everyone" (shows removed tombstone to everyone!).
     * Rules:
     * - Delete for Me: Any active participant can hide any message from their own view (never removes files/history for others).
     * - Delete for Everyone:
     *     * Files / Documents / Images: ONLY Admin can delete for everyone (removes file from software).
     *     * Text-only messages: Admin (any message) OR Sender (their own message).
     */
    public function deleteChatMessage(Request $request, Project $project, ProjectMessage $message)
    {
        $access = $this->authorizeProjectAccess($project);
        $channel = $message->chat_channel ?: 'team';
        if (!$this->canAccessChannel($access, $channel) || (int)$message->project_id !== (int)$project->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $scope = $request->input('scope', 'everyone');
        if (!in_array($scope, ['me', 'everyone'], true)) {
            $scope = 'me';
        }

        $authId = (int)Auth::id();

        if ($scope === 'me') {
            $hiddenFor = is_array($message->deleted_for_users) ? array_map('intval', $message->deleted_for_users) : [];
            if (!in_array($authId, $hiddenFor, true)) {
                $hiddenFor[] = $authId;
                $message->deleted_for_users = array_values(array_unique($hiddenFor));
                $message->save();
            }

            return response()->json([
                'success' => true,
                'scope'   => 'me',
                'message' => 'Message deleted for you.',
            ]);
        }

        // === DELETE FOR EVERYONE ===
        $hasAttachment = !empty($message->attachment);
        $isSender = (int)$message->sender_id === $authId;

        if ($hasAttachment && !$access['isAdmin']) {
            return response()->json([
                'success' => false,
                'message' => 'Only Admin can delete shared files/documents for everyone. You may use "Delete for Me".',
            ], 403);
        }

        if (!$access['isAdmin'] && !$isSender) {
            return response()->json([
                'success' => false,
                'message' => 'Only Admin or the message sender can delete this message for everyone.',
            ], 403);
        }

        // Remove physical attachment file if present
        $oldFileName = $message->attachment_name;
        if ($hasAttachment) {
            $fullPath = $this->resolveChatFilePath($message->attachment);
            if ($fullPath && file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $message->deleted_for_everyone = true;
        $message->deleted_by           = $authId;
        $message->deleted_at           = now();
        $message->message              = null;
        $message->attachment           = null;
        $message->attachment_name      = null;
        $message->attachment_type      = null;
        $message->save();
        $message->load('deletedByUser');

        Activity::create([
            'auth_id'     => $authId,
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_messages',
            'table_id'    => $project->id,
            'operation'   => 'delete_for_everyone',
            'description' => (Auth::user()->name ?? 'User') . ' deleted message #' . $message->id . ($oldFileName ? " (File: {$oldFileName})" : '') . ' for everyone in ' . $project->project_name,
        ]);

        return response()->json([
            'success'       => true,
            'scope'         => 'everyone',
            'deleted_label' => $this->buildDeletedLabel($message, $authId),
        ]);
    }

    /* ================================================================
       CENTRALIZED PROJECT CREDENTIALS VAULT & PASSWORD CHANGE HISTORY
    ================================================================ */

    public function storeCredential(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canAddCredentials']) {
            abort(403, 'You do not have permission to add project credentials.');
        }

        $data = $request->validate([
            'credential_type' => 'required|in:mobile_app,website_user,website_admin,software,instagram,facebook,youtube_social,other',
            'title'           => 'required|string|max:255',
            'login_url'       => 'nullable|string|max:500',
            'username'        => 'nullable|string|max:255',
            'password'        => 'required|string|max:500',
            'notes'           => 'nullable|string|max:2000',
        ]);

        $encryptedPassword = ProjectCredential::encryptSecret($data['password']);

        $cred = ProjectCredential::create([
            'project_id'      => $project->id,
            'auth_id'         => Auth::id(),
            'updated_by'      => Auth::id(),
            'company_id'      => $project->company_id ?? Auth::user()->company_id,
            'credential_type' => $data['credential_type'],
            'title'           => $data['title'],
            'login_url'       => $data['login_url'] ?? null,
            'username'        => $data['username'] ?? null,
            'password'        => $encryptedPassword,
            'notes'           => $data['notes'] ?? null,
        ]);

        ProjectCredentialHistory::create([
            'credential_id'    => $cred->id,
            'project_id'       => $project->id,
            'changed_by'       => Auth::id(),
            'credential_title' => $cred->title,
            'credential_type'  => $cred->credential_type,
            'action'           => 'created',
            'old_username'     => null,
            'new_username'     => $cred->username,
            'old_password'     => null,
            'new_password'     => $encryptedPassword,
            'old_login_url'    => null,
            'new_login_url'    => $cred->login_url,
            'change_reason'    => 'Initial credential created',
        ]);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_credentials',
            'table_id'    => $cred->id,
            'operation'   => 'create',
            'description' => "Added credential ({$cred->type_label}: {$cred->title}) to {$project->project_name}",
        ]);

        return back()->with('success', "Credential '{$cred->title}' added securely to Vault!")->with('active_tab', 'credentials');
    }

    public function updateCredential(Request $request, Project $project, ProjectCredential $credential)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canEditCredentials'] || (int)$credential->project_id !== (int)$project->id) {
            abort(403, 'You do not have permission to edit project credentials.');
        }

        $data = $request->validate([
            'credential_type' => 'required|in:mobile_app,website_user,website_admin,software,instagram,facebook,youtube_social,other',
            'title'           => 'required|string|max:255',
            'login_url'       => 'nullable|string|max:500',
            'username'        => 'nullable|string|max:255',
            'password'        => 'nullable|string|max:500',
            'notes'           => 'nullable|string|max:2000',
            'change_reason'   => 'nullable|string|max:1000',
        ]);

        // Snapshot old values BEFORE update for immutable Password Change Audit History
        $oldUsername = $credential->username;
        $oldPassEnc  = $credential->password;
        $oldPlain    = $credential->plain_password;
        $oldUrl      = $credential->login_url;

        $newPlain   = $request->filled('password') ? $data['password'] : $oldPlain;
        $newPassEnc = $request->filled('password') ? ProjectCredential::encryptSecret($data['password']) : $oldPassEnc;

        $credential->update([
            'credential_type' => $data['credential_type'],
            'title'           => $data['title'],
            'login_url'       => $data['login_url'] ?? null,
            'username'        => $data['username'] ?? null,
            'password'        => $newPassEnc,
            'notes'           => $data['notes'] ?? null,
            'updated_by'      => Auth::id(),
        ]);

        $passChanged = ($newPlain !== $oldPlain);
        $defaultReason = $passChanged ? 'Password rotated / updated' : 'Credential details updated';

        ProjectCredentialHistory::create([
            'credential_id'    => $credential->id,
            'project_id'       => $project->id,
            'changed_by'       => Auth::id(),
            'credential_title' => $credential->title,
            'credential_type'  => $credential->credential_type,
            'action'           => 'updated',
            'old_username'     => $oldUsername,
            'new_username'     => $credential->username,
            'old_password'     => $oldPassEnc,
            'new_password'     => $newPassEnc,
            'old_login_url'    => $oldUrl,
            'new_login_url'    => $credential->login_url,
            'change_reason'    => trim((string)($data['change_reason'] ?? '')) ?: $defaultReason,
        ]);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_credentials',
            'table_id'    => $credential->id,
            'operation'   => 'update',
            'description' => "Updated credential ({$credential->type_label}: {$credential->title})" . ($passChanged ? ' [Password Changed]' : '') . " in {$project->project_name}",
        ]);

        return back()->with('success', "Credential '{$credential->title}' updated & logged in Password Change History!")->with('active_tab', 'credentials');
    }

    public function destroyCredential(Project $project, ProjectCredential $credential)
    {
        $access = $this->authorizeProjectAccess($project);
        if (!$access['canDeleteCredentials'] || (int)$credential->project_id !== (int)$project->id) {
            abort(403, 'You do not have permission to delete project credentials.');
        }

        // Preserve audit record in Project Credential History even after deletion!
        ProjectCredentialHistory::create([
            'credential_id'    => $credential->id,
            'project_id'       => $project->id,
            'changed_by'       => Auth::id(),
            'credential_title' => $credential->title,
            'credential_type'  => $credential->credential_type,
            'action'           => 'deleted',
            'old_username'     => $credential->username,
            'new_username'     => null,
            'old_password'     => $credential->password,
            'new_password'     => null,
            'old_login_url'    => $credential->login_url,
            'new_login_url'    => null,
            'change_reason'    => 'Credential deleted from active vault',
        ]);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_credentials',
            'table_id'    => $credential->id,
            'operation'   => 'delete',
            'description' => "Deleted credential ({$credential->type_label}: {$credential->title}) from {$project->project_name}",
        ]);

        $credential->delete();

        return back()->with('success', 'Credential removed from vault (audit trail preserved in History)!')->with('active_tab', 'credentials');
    }

    /* ================================================================
       DEVELOPMENT GIT REPOSITORY LINKS & CODE PUSH HISTORY
    ================================================================ */

    public function updateGitRepos(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if ($access['isClient'] || !($access['isAdmin'] || $access['canManage'] || $access['isMember'])) {
            abort(403, 'You do not have permission to update Git repository links.');
        }

        $data = $request->validate([
            'git_repo_url'        => 'nullable|string|max:500',
            'git_mobile_repo_url' => 'nullable|string|max:500',
            'extra_repo_labels'   => 'nullable|array',
            'extra_repo_labels.*' => 'nullable|string|max:120',
            'extra_repo_urls'     => 'nullable|array',
            'extra_repo_urls.*'   => 'nullable|string|max:500',
        ]);

        $extraRepos = [];
        $labels = $request->input('extra_repo_labels', []);
        $urls   = $request->input('extra_repo_urls', []);
        foreach ($urls as $idx => $urlVal) {
            $cleanUrl = trim((string)$urlVal);
            $cleanLabel = trim((string)($labels[$idx] ?? ''));
            if ($cleanUrl !== '') {
                $extraRepos[] = [
                    'label' => $cleanLabel ?: ('Repository #' . (count($extraRepos) + 1)),
                    'url'   => $cleanUrl,
                ];
            }
        }

        $project->git_repo_url        = trim((string)($data['git_repo_url'] ?? '')) ?: null;
        $project->git_mobile_repo_url = trim((string)($data['git_mobile_repo_url'] ?? '')) ?: null;
        $project->git_extra_repos     = !empty($extraRepos) ? $extraRepos : null;
        $project->save();

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'projects',
            'table_id'    => $project->id,
            'operation'   => 'update',
            'description' => 'Updated Git repository links for ' . $project->project_name,
        ]);

        return back()->with('success', 'Project Git repository links updated successfully!')->with('active_tab', 'git');
    }

    public function storeGitLog(Request $request, Project $project)
    {
        $access = $this->authorizeProjectAccess($project);
        if ($access['isClient'] || !$access['canUpload']) {
            abort(403, 'You do not have permission to log Git push history.');
        }

        $data = $request->validate([
            'repo_target'   => 'required|in:web,mobile,api,other',
            'repo_url'      => 'nullable|string|max:500',
            'branch_name'   => 'required|string|max:120',
            'commit_hash'   => 'nullable|string|max:120',
            'pushed_at'     => 'required|date',
            'push_title'    => 'required|string|max:255',
            'push_details'  => 'required|string|max:5000',
            'files_changed' => 'nullable|string|max:3000',
            'attachment'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,txt,md,csv,zip,rar|max:20480',
        ]);

        $repoUrl = trim((string)($data['repo_url'] ?? ''));
        if ($repoUrl === '') {
            if ($data['repo_target'] === 'mobile') {
                $repoUrl = $project->git_mobile_repo_url ?: $project->git_repo_url;
            } else {
                $repoUrl = $project->git_repo_url ?: $project->git_mobile_repo_url;
            }
        }

        $attachPath = null;
        $attachName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachName = $file->getClientOriginalName();
            $dir = public_path('uploads/project_git');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $attachName);
            $file->move($dir, $safeName);
            $attachPath = 'uploads/project_git/' . $safeName;
        }

        $log = ProjectGitLog::create([
            'project_id'      => $project->id,
            'pushed_by'       => Auth::id(),
            'company_id'      => $project->company_id ?? Auth::user()->company_id,
            'repo_target'     => $data['repo_target'],
            'repo_url'        => $repoUrl ?: null,
            'branch_name'     => trim($data['branch_name']),
            'commit_hash'     => trim((string)($data['commit_hash'] ?? '')) ?: null,
            'pushed_at'       => Carbon::parse($data['pushed_at']),
            'push_title'      => trim($data['push_title']),
            'push_details'    => trim($data['push_details']),
            'files_changed'   => trim((string)($data['files_changed'] ?? '')) ?: null,
            'attachment'      => $attachPath,
            'attachment_name' => $attachName,
        ]);

        Activity::create([
            'auth_id'     => Auth::id(),
            'company_id'  => Auth::user()->company_id,
            'table_name'  => 'project_git_logs',
            'table_id'    => $log->id,
            'operation'   => 'create',
            'description' => "Logged Git push ({$log->branch_name}: {$log->push_title}) in {$project->project_name}",
        ]);

        return back()->with('success', 'Git push history logged successfully!')->with('active_tab', 'git');
    }

    public function updateGitLog(Request $request, Project $project, ProjectGitLog $gitLog)
    {
        $access = $this->authorizeProjectAccess($project);
        $canEditLog = !$access['isClient'] && ($access['isAdmin'] || $access['canManage'] || (int)$gitLog->pushed_by === (int)Auth::id());
        if (!$canEditLog || (int)$gitLog->project_id !== (int)$project->id) {
            abort(403, 'You do not have permission to edit this Git push record.');
        }

        $data = $request->validate([
            'repo_target'   => 'required|in:web,mobile,api,other',
            'repo_url'      => 'nullable|string|max:500',
            'branch_name'   => 'required|string|max:120',
            'commit_hash'   => 'nullable|string|max:120',
            'pushed_at'     => 'required|date',
            'push_title'    => 'required|string|max:255',
            'push_details'  => 'required|string|max:5000',
            'files_changed' => 'nullable|string|max:3000',
            'attachment'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,txt,md,csv,zip,rar|max:20480',
        ]);

        $attachPath = $gitLog->attachment;
        $attachName = $gitLog->attachment_name;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachName = $file->getClientOriginalName();
            $dir = public_path('uploads/project_git');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $attachName);
            $file->move($dir, $safeName);
            $attachPath = 'uploads/project_git/' . $safeName;
        }

        $gitLog->update([
            'repo_target'     => $data['repo_target'],
            'repo_url'        => trim((string)($data['repo_url'] ?? '')) ?: null,
            'branch_name'     => trim($data['branch_name']),
            'commit_hash'     => trim((string)($data['commit_hash'] ?? '')) ?: null,
            'pushed_at'       => Carbon::parse($data['pushed_at']),
            'push_title'      => trim($data['push_title']),
            'push_details'    => trim($data['push_details']),
            'files_changed'   => trim((string)($data['files_changed'] ?? '')) ?: null,
            'attachment'      => $attachPath,
            'attachment_name' => $attachName,
        ]);

        return back()->with('success', 'Git push log updated successfully!')->with('active_tab', 'git');
    }

    public function destroyGitLog(Project $project, ProjectGitLog $gitLog)
    {
        $access = $this->authorizeProjectAccess($project);
        $canDeleteLog = !$access['isClient'] && ($access['isAdmin'] || $access['canManage'] || (int)$gitLog->pushed_by === (int)Auth::id());
        if (!$canDeleteLog || (int)$gitLog->project_id !== (int)$project->id) {
            abort(403, 'You do not have permission to delete this Git push record.');
        }

        $gitLog->delete();

        return back()->with('success', 'Git push log removed!')->with('active_tab', 'git');
    }
}
