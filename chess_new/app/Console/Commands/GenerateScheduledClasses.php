<?php

namespace App\Console\Commands;

use App\Services\ClassScheduleService;
use Illuminate\Console\Command;

class GenerateScheduledClasses extends Command
{
    protected $signature = 'classes:generate {--batch= : Specific Batch ID to generate or refresh schedules for}';
    protected $description = 'Auto-generate upcoming classes, respecting coach unavailability and manual substitution';

    public function handle(ClassScheduleService $scheduleService)
    {
        $batchId = $this->option('batch');

        if ($batchId) {
            $this->info("Synchronizing schedules for Batch ID #{$batchId}...");
            $res = $scheduleService->syncBatch((int)$batchId);
            $this->info("Completed for Batch #{$batchId}: Generated {$res['generated']}, Updated {$res['updated']}, Removed orphans {$res['removed_orphans']}.");
        } else {
            $this->info("Synchronizing schedules for all active batches...");
            $results = $scheduleService->syncAll();
            $totalGen = array_sum(array_column($results, 'generated'));
            $totalUpd = array_sum(array_column($results, 'updated'));
            $totalRem = array_sum(array_column($results, 'removed_orphans'));
            $this->info("Completed all batches: Total Generated {$totalGen}, Total Updated {$totalUpd}, Removed {$totalRem} orphan classes.");
        }

        return Command::SUCCESS;
    }
}
