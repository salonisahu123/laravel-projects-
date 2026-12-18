<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LeadFollow;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeadFollowReminderCron extends Command
{
    protected $signature = 'lead:reminder';
    protected $description = 'Lead follow reminder notifications';

   public function handle()
{
    $now = Carbon::now();

    $followups = LeadFollow::where('scheduled_at', '>', $now)->get();

    foreach ($followups as $follow) {

        $lead = DB::table('leads')
            ->where('id', $follow->lead_id)
            ->first();

        if (!$lead) continue;

        $scheduled = Carbon::parse($follow->scheduled_at);

        // ✅ ONLY TWO USERS
        $usersToNotify = array_filter([
            $follow->lead_owner_id,
            $lead->auth_id
        ]);

        $reminders = [
            15 => 1,
            10 => 2,
            5  => 3,
        ];

        foreach ($reminders as $min => $level) {

            $reminderTime = $scheduled->copy()->subMinutes($min);

            // ⏰ SAFE MATCH
            if ($now->format('Y-m-d H:i') === $reminderTime->format('Y-m-d H:i')) {

                foreach ($usersToNotify as $userId) {

                    if (!$userId) continue;

                    // ✅ IMPORTANT FIX: check per user
                    $exists = DB::table('notifications')
                        ->where('follow_id', $follow->id)
                        ->where('reminder_level', $level)
                        ->where('receiver_id', $userId)
                        ->exists();

                    if (!$exists) {

                        DB::table('notifications')->insert([
                            'receiver_id'    => $userId,
                            'lead_id'        => $follow->lead_id,
                            'follow_id'      => $follow->id,

                            'title'          => "⏰ Follow-up Reminder ({$lead->name})",

                            'message'        =>
                                "Lead: {$lead->name}\n" .
                                "Follow-up Time: " . $scheduled->format('d M Y h:i A') . "\n" .
                                "Reminder: {$min} minutes left",

                            'type'           => 'reminder',
                            'reminder_level' => $level,

                            'is_read'        => 0,
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);
                    }
                }
            }
        }
    }
}
}