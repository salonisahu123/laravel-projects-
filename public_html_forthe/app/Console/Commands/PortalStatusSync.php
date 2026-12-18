<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;

class PortalStatusSync extends Command
{
    protected $signature = 'portal:sync-status';

    protected $description = 'Sync portal status for projects under review';

    public function handle()
    {
        $projects = Project::where('stage_id', 6)->get();

        foreach ($projects as $project) {

            $project->update([
                'portal_status' => 'Under Review',
                'portal_status_updated_at' => now(),
            ]);
        
        }

        return Command::SUCCESS;
    }
}