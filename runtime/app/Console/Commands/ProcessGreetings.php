<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Employee;
use App\Models\GreetingSetting;
use App\Models\WallPost;
use Carbon\Carbon;

class ProcessGreetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'greetings:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process automatic greetings for birthdays, work anniversaries, and wedding anniversaries.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        
        $employees = Employee::where('status', 'Active')->get();
        
        $settingsCache = [];
        
        foreach ($employees as $employee) {
            $bId = $employee->business_id;
            
            if (!isset($settingsCache[$bId])) {
                $settingsCache[$bId] = GreetingSetting::where('business_id', $bId)->get()->keyBy('type');
            }
            $settings = $settingsCache[$bId];

            // 1. Birthday
            if ($employee->dob && Carbon::parse($employee->dob)->format('m-d') === $today->format('m-d')) {
                $this->processGreeting($employee, $settings->get('birthday'), 'birthday');
            }

            // 2. Work Anniversary
            if ($employee->joining_date) {
                $joinDate = Carbon::parse($employee->joining_date);
                if ($joinDate->format('m-d') === $today->format('m-d') && $joinDate->year < $today->year) {
                    $years = $today->year - $joinDate->year;
                    $this->processGreeting($employee, $settings->get('work_anniversary'), 'anniversary', $years);
                }
            }
            
            // 3. Wedding Anniversary (Assuming 'wedding_date' or similar field exists. Let's check employee table safely.)
            // If the field doesn't exist, we skip.
            if (\Schema::hasColumn('employees', 'wedding_date') && $employee->wedding_date) {
                $weddingDate = Carbon::parse($employee->wedding_date);
                if ($weddingDate->format('m-d') === $today->format('m-d') && $weddingDate->year < $today->year) {
                    $this->processGreeting($employee, $settings->get('wedding_anniversary'), 'wedding');
                }
            }
        }
        
        $this->info('Greetings processed successfully.');
    }

    private function processGreeting($employee, $setting, $type, $years = null)
    {
        if (!$setting || !$setting->is_enabled) {
            return;
        }

        $body = $setting->body;
        $body = str_replace('{{first_name}}', $employee->first_name, $body);
        $body = str_replace('{{last_name}}', $employee->last_name ?? '', $body);
        if ($years) {
            $body = str_replace('{{work_years}}', $years, $body);
        }

        // Post on feed
        if ($setting->post_on_feed) {
            // Check if already posted today to prevent duplicates
            $exists = WallPost::where('target_employee_id', $employee->id)
                ->where('type', $type)
                ->whereDate('created_at', Carbon::today())
                ->exists();

            if (!$exists) {
                WallPost::create([
                    'business_id' => $employee->business_id,
                    'author_id' => null, // System generated
                    'target_employee_id' => $employee->id,
                    'type' => $type,
                    'content' => $body,
                    'image_url' => asset("assets/images/defaults/{$type}.png"), // Assuming a default image exists
                ]);
            }
        }

        // TODO: Send Email to employee and optionally to managers if ($setting->send_to_managers)
        // TODO: Send Push Notification via Workman app
    }
}
