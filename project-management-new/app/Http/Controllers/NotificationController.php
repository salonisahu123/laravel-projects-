<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use App\Models\UserFcmToken;
use App\Services\RealtimeNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationController extends Controller
{
    /**
     * Dispatch automatic pre-meeting reminders for any upcoming pending meetings
     * whose start time is within their configured reminder_minutes window.
     */
    public static function dispatchDueMeetingReminders(): void
    {
        try {
            $now = Carbon::now();
            $lookAheadDate = $now->copy()->addDays(2)->toDateString();
            $todayDate = $now->toDateString();

            $dueMeetings = Meeting::with('attendees')
                ->whereNull('reminder_sent_at')
                ->whereNotIn('meeting_status', ['completed', 'cancel'])
                ->whereBetween('event_date', [$todayDate, $lookAheadDate])
                ->get();

            foreach ($dueMeetings as $meeting) {
                if (!$meeting->event_date || !$meeting->start_time) {
                    continue;
                }
                $startAt = Carbon::parse($meeting->event_date . ' ' . $meeting->start_time);
                $leadMins = max(5, (int)($meeting->reminder_minutes ?? 15));
                $diffMins = $now->diffInMinutes($startAt, false);

                // Fire reminder when meeting is within reminder window (and hasn't started >10 mins ago)
                if ($diffMins <= $leadMins && $diffMins >= -10) {
                    $recipientIds = $meeting->attendees->pluck('id')->map(fn($id) => (int)$id)->all();
                    $adminIds = DB::table('users')->where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->all();
                    $recipientIds = array_merge($recipientIds, $adminIds);
                    if ($meeting->auth_id) {
                        $recipientIds[] = (int)$meeting->auth_id;
                    }
                    $recipientIds = array_values(array_unique(array_filter($recipientIds)));

                    $whenLabel = $diffMins > 0
                        ? "Starts in {$diffMins} min (" . $startAt->format('h:i A') . ')'
                        : 'Starting now (' . $startAt->format('h:i A') . ')';
                    $sourceUrl = $meeting->project_id
                        ? '/projects/' . $meeting->project_id . '/workspace#meetings'
                        : '/meetings/create';

                    $rows = [];
                    foreach ($recipientIds as $rid) {
                        $rows[] = [
                            'auth_id'        => $meeting->auth_id ?: $rid,
                            'receiver_id'    => $rid,
                            'company_id'     => $meeting->company_id,
                            'title'          => '⏰ Meeting Reminder: ' . $meeting->title,
                            'message'        => $whenLabel . ($meeting->location ? ' • ' . $meeting->location : ''),
                            'type'           => 'meeting_reminder',
                            'source'         => $sourceUrl,
                            'reminder_level' => 1,
                            'is_read'        => 0,
                            'created_at'     => $now,
                            'updated_at'     => $now,
                        ];
                    }

                    if (!empty($rows)) {
                        DB::table('notifications')->insert($rows);
                        RealtimeNotificationService::pushToUsers(
                            $recipientIds,
                            '⏰ Meeting Reminder: ' . $meeting->title,
                            $whenLabel . ($meeting->location ? ' • ' . $meeting->location : ''),
                            'meeting_reminder',
                            $sourceUrl
                        );
                    }

                    // Stamp immediately BEFORE sending reminder emails so concurrent polls never duplicate
                    $meeting->reminder_sent_at = $now;
                    $meeting->save();

                    // Also send pre-meeting reminder emails to attendees + Admin + Creator
                    try {
                        $meeting->loadMissing(['project', 'auth', 'attendees']);
                        $usersToMail = User::whereIn('id', $recipientIds)->get();
                        $fromAddr = config('mail.from.address') ?: config('mail.mailers.smtp.username');
                        $fromName = config('mail.from.name') ?: 'ACT T CONNECT';
                        $remSubject = '⏰ Meeting Reminder: ' . $meeting->title . ' (' . $whenLabel . ')';
                        $dateFmt = Carbon::parse($meeting->event_date)->format('d M Y');
                        $timeFmt = Carbon::parse($meeting->start_time)->format('h:i A')
                            . ($meeting->end_time ? ' - ' . Carbon::parse($meeting->end_time)->format('h:i A') : '');
                        $partList = $meeting->attendees->pluck('name')->implode(', ');

                        $seenRemEmails = [];
                        foreach ($usersToMail as $u) {
                            $em = trim((string)($u->email ?? ''));
                            if ($em === '' || !filter_var($em, FILTER_VALIDATE_EMAIL)) continue;
                            $low = strtolower($em);
                            if (isset($seenRemEmails[$low])) continue;
                            $seenRemEmails[$low] = true;

                            $emailData = [
                                'name'                => $u->name ?: 'Team Member',
                                'date'                => $dateFmt,
                                'time'                => $timeFmt,
                                'title'               => $meeting->title,
                                'projectName'         => $meeting->project->project_name ?? null,
                                'discussionTypeLabel' => $meeting->discussion_type_label,
                                'location'            => $meeting->location,
                                'description'         => $meeting->description,
                                'scheduledBy'         => $meeting->auth->name ?? 'ACT T CONNECT',
                                'participantsList'    => $partList ?: 'Scheduled Team',
                                'isReminder'          => true,
                                'whenLabel'           => $whenLabel,
                            ];

                            try {
                                Mail::send('Mail.link', $emailData, function ($msg) use ($em, $remSubject, $fromAddr, $fromName) {
                                    if ($fromAddr) $msg->from($fromAddr, $fromName);
                                    $msg->to($em);
                                    $msg->subject($remSubject);
                                });
                            } catch (\Throwable $mailErr) {
                                Log::error('Meeting reminder email failed', [
                                    'meeting_id' => $meeting->id,
                                    'recipient'  => $em,
                                    'error'      => $mailErr->getMessage(),
                                ]);
                            }
                        }
                    } catch (\Throwable $e) {
                        Log::error('Meeting reminder email batch failed: ' . $e->getMessage());
                    }
                }
            }
        } catch (\Throwable $e) {
            // Safe fallback so polling never breaks
        }
    }

    public function getNotifications(Request $request)
    {
        if (!$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('dashboard');
        }

        $userId = auth()->id();

        // Automatically stamp "delivered_at" for any undelivered project chat messages when user's system polls
        try {
            DB::table('project_message_receipts')
                ->where('user_id', $userId)
                ->whereNull('delivered_at')
                ->update([
                    'delivered_at' => now(),
                    'updated_at'   => now(),
                ]);
        } catch (\Throwable $e) {
        }

        // Fire due pre-meeting reminders live
        self::dispatchDueMeetingReminders();

        $notifications = DB::table('notifications')
            ->where('receiver_id', $userId)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $unreadCount = DB::table('notifications')
            ->where('receiver_id', $userId)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $userId = auth()->id();

        DB::table('notifications')
            ->where('id', $id)
            ->where('receiver_id', $userId)
            ->update([
                'is_read'    => 1,
                'updated_at' => now(),
            ]);

        $unreadCount = DB::table('notifications')
            ->where('receiver_id', $userId)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'status'       => true,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAllAsRead()
    {
        $userId = auth()->id();

        DB::table('notifications')
            ->where('receiver_id', $userId)
            ->where('is_read', 0)
            ->update([
                'is_read'    => 1,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status'       => true,
            'unread_count' => 0,
        ]);
    }

    public function generateFollowupNotifications(Request $request)
    {
        if (!$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('dashboard');
        }

        self::dispatchDueMeetingReminders();
        return response()->json(['status' => true]);
    }

    /**
     * Register or refresh this browser/device's Firebase Cloud Messaging (FCM) push token.
     */
    public function registerFcmToken(Request $request)
    {
        $request->validate([
            'token'       => 'required|string|max:500',
            'device_info' => 'nullable|string|max:255',
        ]);

        $authUser = auth()->user();
        UserFcmToken::updateOrCreate(
            ['token' => trim($request->input('token'))],
            [
                'user_id'      => $authUser->id,
                'company_id'   => $authUser->company_id,
                'device_info'  => trim((string)$request->input('device_info', substr((string)$request->userAgent(), 0, 200))),
                'last_used_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Remove this browser's FCM token (e.g., on explicit Logout).
     */
    public function removeFcmToken(Request $request)
    {
        $token = trim((string)$request->input('token', ''));
        if ($token !== '') {
            UserFcmToken::where('token', $token)->delete();
        }
        return response()->json(['success' => true]);
    }

    /**
     * Silent session keep-alive & CSRF token refresh.
     * Also checks in real-time whether the user logged in from another device.
     */
    public function keepAlive(Request $request)
    {
        if (!$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('dashboard');
        }

        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = $request->session()->getId();
            $storedSessionId = \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->value('session_id');

            if (!empty($storedSessionId) && $storedSessionId !== $currentSessionId) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return response()->json([
                    'authenticated'              => false,
                    'logged_out_by_other_device' => true,
                    'message'                    => 'Aapka account kisi doosre system par login ho gaya hai. Is system se logout kar diya gaya hai.',
                ], 401);
            }

            return response()->json([
                'authenticated' => true,
                'csrf_token'    => csrf_token(),
            ]);
        }

        return response()->json([
            'authenticated' => false,
            'csrf_token'    => csrf_token(),
        ]);
    }
}
