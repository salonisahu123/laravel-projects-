<?php

namespace App\Console\Commands;

use App\Services\FeeAutomationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyFees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fees:generate-monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily 12:00 AM automated check for monthly fee generation, advance balance adjustment, and overdue status updates';

    /**
     * Execute the console command.
     */
    public function handle(FeeAutomationService $feeAutomation)
    {
        $this->info('Starting automated daily fee check (12:00 AM cycle)...');
        Log::info('GenerateMonthlyFees cron started.');

        $result = $feeAutomation->runDailyAutomation();

        $this->info(
            "Completed: {$result['generated']} new monthly fee records generated, " .
            "{$result['advance_adjusted']} advance balances auto-adjusted, " .
            "{$result['marked_overdue']} records marked overdue."
        );

        Log::info('GenerateMonthlyFees cron completed.', $result);

        return Command::SUCCESS;
    }
}
