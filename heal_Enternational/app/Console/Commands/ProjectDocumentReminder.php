<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Models\Notification;
use Carbon\Carbon;

class ProjectDocumentReminder extends Command
{
    protected $signature = 'reminder:documents';

    protected $description = 'Send reminder if mandatory documents are not uploaded';

    public function handle()
    {
        $projects = Project::with('documents')
        ->where('stage_id', 2)
        ->where('created_at', '<=', Carbon::now()->subDays(3))
        ->get();

        foreach ($projects as $project) {

            $totalMandatory = $project->documents()
                ->where('is_mandatory', 1)
                ->count();

            $uploadedMandatory = $project->documents()
                ->where('is_mandatory', 1)
                ->whereIn('status', ['uploaded', 'verified'])
                ->count();

            // Skip if all mandatory documents uploaded
            if ($totalMandatory > 0 && $totalMandatory == $uploadedMandatory) {
                continue;
            }

            // One reminder per day
          $alreadySent = Notification::where('project_id', $project->id)
        ->where('type', 'document_missing')
        ->where('title', 'Document Upload Pending')
        ->whereDate('created_at', today())
        ->exists();

            if ($alreadySent) {
                continue;
            }

            Notification::create([
                'user_id' => $project->client_id,
                'project_id' => $project->id,
                'type' => 'document_missing',
                'title' => 'Document Upload Pending',
                'body' => 'Please upload pending mandatory documents for project: '.$project->project_name,
                'is_read' => 0,
                'sent_via_sms' => 0,
                'sent_via_email' => 0,
            ]);
        }

        $this->info('Document reminder processed successfully.');

        return Command::SUCCESS;
    }
}