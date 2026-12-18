<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\HrNotification;
use App\Models\Employee;
use App\Models\Department;
use App\Models\AppNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process and dispatch scheduled HR notifications that are due';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->format('Y-m-d');
        $currentTime = Carbon::now()->format('H:i');

        $dueNotifications = HrNotification::where('status', 'scheduled')
            ->where(function($q) use ($today, $currentTime) {
                $q->where('send_date', '<', $today)
                  ->orWhere(function($sub) use ($today, $currentTime) {
                      $sub->where('send_date', $today)
                          ->where(function($subTime) use ($currentTime) {
                              $subTime->whereNull('send_time')
                                      ->orWhere('send_time', '<=', $currentTime);
                          });
                  });
            })->get();

        $this->info("Found {$dueNotifications->count()} due scheduled notification(s).");

        $totalDispatched = 0;
        foreach ($dueNotifications as $notification) {
            $count = $this->dispatchNotification($notification);
            $notification->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            $totalDispatched += $count;
            $this->info("Dispatched notification #{$notification->id} '{$notification->subject}' to {$count} employee(s).");
        }

        $this->info("Finished. Total notifications delivered: {$totalDispatched}.");
        return Command::SUCCESS;
    }

    private function dispatchNotification($notification)
    {
        try {
            $details = json_decode($notification->sent_to_details, true) ?: [];
            $targetEmployeeIds = $details['target_ids'] ?? [];

            if (empty($targetEmployeeIds)) {
                if ($notification->sent_to_type === 'single') {
                    if (!empty($details['employee_id'])) {
                        $targetEmployeeIds = [$details['employee_id']];
                    }
                } else {
                    $scope = $details['scope'] ?? 'all';
                    $query = Employee::where('status', 'Active');
                    if ($notification->business_id) {
                        $query->where('business_id', $notification->business_id);
                    }

                    if ($scope === 'location' && !empty($details['location_id'])) {
                        $locId = $details['location_id'];
                        $query->whereHas('workProfiles', function($q) use ($locId) {
                            $q->where('location_id', $locId);
                        });
                    } elseif ($scope === 'department' && !empty($details['department_id'])) {
                        $dept = Department::find($details['department_id']);
                        if ($dept) {
                            $query->where('department', $dept->name);
                        }
                    }

                    $targetEmployeeIds = $query->pluck('id')->toArray();
                }
            }

            $count = 0;
            foreach ($targetEmployeeIds as $empId) {
                if (!$empId) continue;
                AppNotification::create([
                    'business_id' => $notification->business_id,
                    'employee_id' => $empId,
                    'title' => $notification->subject,
                    'message' => $notification->message,
                    'type' => 'hr_notification',
                    'is_read' => 0
                ]);
                $count++;
            }

            return $count;
        } catch (\Exception $e) {
            Log::error("Console scheduled dispatch failed for notification #{$notification->id}: " . $e->getMessage());
            return 0;
        }
    }
}
