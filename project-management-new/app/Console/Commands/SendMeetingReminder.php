<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Meeting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendMeetingReminder extends Command
{
    protected $signature = 'app:send-meeting-reminder';
    protected $description = 'Send meeting reminder';

    public function handle()
    {
        $now = Carbon::now('Asia/Kolkata');

        Log::info('🔔 Reminder command started at: ' . $now);

        $meetings = Meeting::with(['attendees', 'lead'])->get();

        foreach ($meetings as $meeting) {

            $meetingDateTime = Carbon::parse(
                $meeting->event_date . ' ' . $meeting->start_time,
                'Asia/Kolkata'
            );

            $diffMinutes = $now->diffInMinutes($meetingDateTime, false);

            Log::info("👉 Meeting ID {$meeting->id} | Diff: {$diffMinutes}");

            // ✅ 60 MIN REMINDER (safe window)
            if ($diffMinutes <= 60 && $diffMinutes > 59 && !$meeting->reminder_60_sent) {

                Log::info("✅ Reminder sending started for Meeting ID: {$meeting->id}");

                // 👥 1. Attendees
                foreach ($meeting->attendees as $user) {

                    if (!empty($user->email)) {

                        Mail::raw(
                            "Reminder: '{$meeting->title}' at {$meeting->start_time}",
                            function ($message) use ($user) {
                                $message->to($user->email)
                                        ->subject('Meeting Reminder');
                            }
                        );

                        Log::info("📧 Attendee sent: {$user->email}");
                    }
                }

                // 👤 2. Lead Owner
                if ($meeting->category_type === 'lead_meeting' && $meeting->lead) {

                    $owner = User::find($meeting->lead->lead_owner_id);

                    if ($owner && $owner->email) {

                        Mail::raw(
                            "Lead Meeting Reminder: '{$meeting->title}'",
                            function ($message) use ($owner) {
                                $message->to($owner->email)
                                        ->subject('Lead Reminder');
                            }
                        );

                        Log::info("📧 Lead owner sent: {$owner->email}");
                    }
                }

                // 👤 3. Lead Client (FIXED FIELD)
                if (!empty($meeting->lead_client_email)) {

                    Mail::raw(
                        "Lead Meeting Reminder: '{$meeting->title}' at {$meeting->start_time}",
                        function ($message) use ($meeting) {
                            $message->to($meeting->lead_client_email)
                                    ->subject('Lead Reminder');
                        }
                    );

                    Log::info("📧 Client sent: {$meeting->lead_client_email}");
                }

                // ✅ Mark as sent (VERY IMPORTANT)
                $meeting->update([
                    'reminder_60_sent' => 1
                ]);

                Log::info("✔ Marked as sent for Meeting ID: {$meeting->id}");
            }
            else {
                Log::info("❌ Skipped Meeting ID: {$meeting->id}");
            }
        }

        Log::info('🏁 Reminder command finished');
    }
}