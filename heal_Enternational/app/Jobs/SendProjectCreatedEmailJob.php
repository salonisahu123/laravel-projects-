<?php

namespace App\Jobs;

use App\Mail\ProjectCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendProjectCreatedEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $project;

    public function __construct($project)
    {
        $this->project = $project;
    }

    public function handle()
    {
        $client = $this->project->client;

        if ($client && $client->email) {
            Mail::to($client->email)
                ->send(new ProjectCreatedMail($this->project));
        }

        \Log::info("EMAIL JOB EXECUTED for Project ID: " . $this->project->id);
    }
}