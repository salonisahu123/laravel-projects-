<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\HrNotification;
use App\Models\LeaveRequest;
use App\Models\MissingPunchRequest;
use App\Models\SystemNotificationLog;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationService
{
    /**
     * Get dynamic notifications for topbar
     */
    public static function getNotifications($businessId = null)
    {
        if (!$businessId && Auth::check()) {
            $businessId = session('active_business_id', Auth::user()->active_business_id);
        }

        // 1. Ensure initial records exist in app_notifications
        self::ensureInitialNotifications($businessId);

        // 2. Query AppNotifications for current business
        $query = AppNotification::query();
        if ($businessId) {
            $query->where(function ($q) use ($businessId) {
                $q->where('business_id', $businessId)->orWhereNull('business_id');
            });
        }
        $appNotifs = $query->orderBy('created_at', 'desc')->limit(20)->get();

        $items = collect();

        // 3. Pending Leave Requests (Real-time)
        try {
            if (Schema::hasTable('leave_requests')) {
                $leaveQuery = LeaveRequest::where('status', 'Pending');
                if ($businessId) {
                    $leaveQuery->where('business_id', $businessId);
                }
                $pendingLeaves = $leaveQuery->with('employee')->orderBy('created_at', 'desc')->limit(5)->get();

                foreach ($pendingLeaves as $lr) {
                    $empName = $lr->employee ? ($lr->employee->first_name . ' ' . $lr->employee->last_name) : 'Employee #' . $lr->employee_id;
                    $items->push((object)[
                        'id' => 'leave_' . $lr->id,
                        'db_id' => $lr->id,
                        'title' => 'Leave Application: ' . $empName,
                        'message' => 'Applied for ' . ($lr->total_days ?? 1) . ' day(s) leave (' . Carbon::parse($lr->from_date)->format('d M') . ' to ' . Carbon::parse($lr->to_date)->format('d M') . ')',
                        'type' => 'alert',
                        'icon' => 'bx bx-calendar-event',
                        'icon_color' => 'bg-warning-subtle text-warning',
                        'action_url' => url('/hr/requests/leave'),
                        'is_read' => 0,
                        'created_at' => Carbon::parse($lr->created_at ?? now()),
                        'time_ago' => Carbon::parse($lr->created_at ?? now())->diffForHumans(),
                    ]);
                }
            }
        } catch (\Exception $e) {}

        // 4. Pending Missing Punch Requests (Real-time)
        try {
            if (Schema::hasTable('missing_punch_requests')) {
                $punchQuery = MissingPunchRequest::where('status', 'Pending');
                if ($businessId) {
                    $punchQuery->where('business_id', $businessId);
                }
                $pendingPunches = $punchQuery->with('employee')->orderBy('created_at', 'desc')->limit(5)->get();
 
                foreach ($pendingPunches as $pr) {
                    $empName = $pr->employee ? ($pr->employee->first_name . ' ' . $pr->employee->last_name) : 'Employee #' . $pr->employee_id;
                    $items->push((object)[
                        'id' => 'punch_' . $pr->id,
                        'db_id' => $pr->id,
                        'title' => 'Missing Punch: ' . $empName,
                        'message' => 'Regularization requested for ' . Carbon::parse($pr->attendance_date)->format('d M Y'),
                        'type' => 'alert',
                        'icon' => 'bx bx-time-five',
                        'icon_color' => 'bg-danger-subtle text-danger',
                        'action_url' => url('/hr/requests/attendance'),
                        'is_read' => 0,
                        'created_at' => Carbon::parse($pr->created_at ?? now()),
                        'time_ago' => Carbon::parse($pr->created_at ?? now())->diffForHumans(),
                    ]);
                }
            }
        } catch (\Exception $e) {}

        // 5. Pending Tickets (Real-time)
        try {
            if (Schema::hasTable('tickets')) {
                $ticketQuery = Ticket::whereNotIn('status', ['Closed', 'Resolved']);
                if ($businessId) {
                    $ticketQuery->where('business_id', $businessId);
                }
                $pendingTickets = $ticketQuery->orderBy('created_at', 'desc')->limit(5)->get();

                foreach ($pendingTickets as $tk) {
                    $items->push((object)[
                        'id' => 'ticket_' . $tk->id,
                        'db_id' => $tk->id,
                        'title' => 'Helpdesk Ticket #' . $tk->id,
                        'message' => $tk->subject ?? 'New support ticket raised',
                        'type' => 'message',
                        'icon' => 'bx bx-support',
                        'icon_color' => 'bg-info-subtle text-info',
                        'action_url' => url('/tickets'),
                        'is_read' => 0,
                        'created_at' => Carbon::parse($tk->created_at ?? now()),
                        'time_ago' => Carbon::parse($tk->created_at ?? now())->diffForHumans(),
                    ]);
                }
            }
        } catch (\Exception $e) {}

        // 6. Map app_notifications
        foreach ($appNotifs as $an) {
            $items->push((object)[
                'id' => 'app_' . $an->id,
                'db_id' => $an->id,
                'title' => $an->title,
                'message' => $an->message,
                'type' => $an->type ?? 'alert',
                'icon' => $an->icon ?: ($an->type === 'message' ? 'ri-broadcast-line' : 'ri-chat-3-fill'),
                'icon_color' => $an->icon_color ?: 'bg-primary-subtle text-primary',
                'action_url' => route('notifications.center', ['id' => $an->id]),
                'is_read' => (bool)$an->is_read,
                'created_at' => Carbon::parse($an->created_at ?? now()),
                'time_ago' => Carbon::parse($an->created_at ?? now())->diffForHumans(),
            ]);
        }

        // Sort all items by created_at DESC
        $sortedItems = $items->sortByDesc('created_at')->values();

        $all = $sortedItems;
        $messages = $sortedItems->filter(function ($item) {
            return $item->type === 'message';
        })->values();
        $alerts = $sortedItems->filter(function ($item) {
            return $item->type === 'alert';
        })->values();

        $unreadCount = $sortedItems->where('is_read', false)->count();

        return (object)[
            'all' => $all,
            'messages' => $messages,
            'alerts' => $alerts,
            'unread_count' => $unreadCount,
            'all_count' => $all->count(),
            'messages_count' => $messages->count(),
            'alerts_count' => $alerts->count(),
        ];
    }

    /**
     * Seed realistic initial notifications into app_notifications if table is empty
     */
    private static function ensureInitialNotifications($businessId)
    {
        try {
            if (!Schema::hasTable('app_notifications')) {
                return;
            }

            if (AppNotification::count() === 0) {
                // Populate from SystemNotificationLog or realistic defaults
                $logs = [];
                if (Schema::hasTable('system_notification_logs')) {
                    $logs = SystemNotificationLog::orderBy('sent_at', 'desc')->limit(8)->get();
                }

                if (!empty($logs) && $logs->count() > 0) {
                    foreach ($logs as $log) {
                        $isMsg = stripos($log->channel, 'SMS') !== false || stripos($log->channel, 'WhatsApp') !== false || stripos($log->title, 'Message') !== false;
                        AppNotification::create([
                            'business_id' => $businessId ?: $log->business_id,
                            'title' => $log->title,
                            'message' => $log->message,
                            'type' => $isMsg ? 'message' : 'alert',
                            'icon' => self::detectIcon($log->title),
                            'icon_color' => self::detectColor($log->title),
                            'action_url' => url('/report/notification_logs'),
                            'is_read' => 0,
                            'created_at' => $log->sent_at ?: now()->subHours(rand(1, 48)),
                        ]);
                    }
                } else {
                    // Seed standard realistic HRMS notifications
                    $seedData = [
                        [
                            'title' => 'Shift Punch-Out Reminder',
                            'message' => 'Your shift scheduled end time has arrived. Please remember to record your punch-out on PingHR.',
                            'type' => 'alert',
                            'icon' => 'bx bx-time',
                            'icon_color' => 'bg-warning-subtle text-warning',
                            'action_url' => url('/attendance_register'),
                            'created_at' => now()->subMinutes(12),
                        ],
                        [
                            'title' => 'Salary Slip for October 2026 Ready',
                            'message' => 'October 2026 salary slips have been generated and published. Check Self-Service portal.',
                            'type' => 'alert',
                            'icon' => 'bx bx-file',
                            'icon_color' => 'bg-success-subtle text-success',
                            'action_url' => url('/salary_slip'),
                            'created_at' => now()->subHours(3),
                        ],
                        [
                            'title' => 'Holiday Announcement: Diwali Festival',
                            'message' => 'The showroom and workshop will remain closed on 01-Nov-2026 on account of Diwali. Happy Diwali!',
                            'type' => 'message',
                            'icon' => 'bx bx-party',
                            'icon_color' => 'bg-info-subtle text-info',
                            'action_url' => url('/hr/notifications'),
                            'created_at' => now()->subDays(1),
                        ],
                        [
                            'title' => 'Missing Punch Alert for Yesterday',
                            'message' => 'Our system noticed a missing out-punch on your record yesterday. Please submit a regularization request.',
                            'type' => 'alert',
                            'icon' => 'bx bx-error-circle',
                            'icon_color' => 'bg-danger-subtle text-danger',
                            'action_url' => url('/manual_updates'),
                            'created_at' => now()->subDays(2),
                        ],
                        [
                            'title' => 'New POSH & Workplace Safety Policy Published',
                            'message' => 'Company has updated its Code of Conduct & POSH policy. Please review and acknowledge.',
                            'type' => 'message',
                            'icon' => 'bx bx-shield-quarter',
                            'icon_color' => 'bg-primary-subtle text-primary',
                            'action_url' => url('/hr/alerts'),
                            'created_at' => now()->subDays(3),
                        ],
                    ];

                    foreach ($seedData as $item) {
                        AppNotification::create(array_merge($item, [
                            'business_id' => $businessId,
                            'is_read' => 0,
                        ]));
                    }
                }
            }
        } catch (\Exception $e) {
            // Fail safely
        }
    }

    private static function detectIcon($title)
    {
        $t = strtolower($title);
        if (str_contains($t, 'punch') || str_contains($t, 'shift')) return 'bx bx-time-five';
        if (str_contains($t, 'salary') || str_contains($t, 'payroll')) return 'bx bx-wallet';
        if (str_contains($t, 'holiday') || str_contains($t, 'diwali')) return 'bx bx-party';
        if (str_contains($t, 'safety') || str_contains($t, 'posh') || str_contains($t, 'drill')) return 'bx bx-shield-quarter';
        if (str_contains($t, 'birthday')) return 'bx bx-cake';
        if (str_contains($t, 'leave')) return 'bx bx-calendar';
        if (str_contains($t, 'appraisal') || str_contains($t, 'kpi')) return 'bx bx-award';
        if (str_contains($t, 'sync') || str_contains($t, 'biometric')) return 'bx bx-sync';
        return 'bx bx-bell';
    }

    private static function detectColor($title)
    {
        $t = strtolower($title);
        if (str_contains($t, 'punch') || str_contains($t, 'missing')) return 'bg-warning-subtle text-warning';
        if (str_contains($t, 'salary') || str_contains($t, 'approved') || str_contains($t, 'sync')) return 'bg-success-subtle text-success';
        if (str_contains($t, 'holiday') || str_contains($t, 'birthday')) return 'bg-info-subtle text-info';
        if (str_contains($t, 'safety') || str_contains($t, 'drill') || str_contains($t, 'alert')) return 'bg-danger-subtle text-danger';
        return 'bg-primary-subtle text-primary';
    }
}
