<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ZoomService;
use App\Models\Schedule;
use Illuminate\Support\Facades\Log;

class SyncZoomRecordings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:sync-recordings {--days=30 : Number of past days to check} {--download : Also download MP4 files locally}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync completed Zoom cloud recordings with scheduled classes in database';

    public function handle(ZoomService $zoom)
    {
        $days = (int) $this->option('days');
        $alsoDownload = (bool) $this->option('download');

        $fromDate = now()->subDays($days)->toDateString();
        $toDate = now()->toDateString();

        // Collect all host emails: active coaches + default host
        $coachEmails = \App\Models\User::where('user_type', 'coach')->pluck('email')->toArray();
        $defaultHost = config('services.zoom.host_email');
        if ($defaultHost) {
            $coachEmails[] = $defaultHost;
        }
        $hostEmails = array_values(array_unique(array_filter($coachEmails)));

        try {
            $token = $zoom->generateAccessToken();
        } catch (\Throwable $e) {
            $this->error("Failed to generate Zoom access token: " . $e->getMessage());
            return 1;
        }

        $allMeetings = [];

        foreach ($hostEmails as $hostEmail) {
            $this->info("Fetching Zoom Cloud Recordings for host: {$hostEmail} from {$fromDate} to {$toDate}...");

            try {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withToken($token)
                    ->get("https://api.zoom.us/v2/users/{$hostEmail}/recordings", [
                        'from' => $fromDate,
                        'to'   => $toDate,
                        'page_size' => 300,
                    ]);

                if (!$response->successful()) {
                    $this->warn("Zoom API returned status {$response->status()} for host {$hostEmail}: " . $response->body());
                    continue;
                }

                $data = $response->json();
                $hostMeetings = $data['meetings'] ?? [];
                $this->info("Found " . count($hostMeetings) . " recordings for host {$hostEmail}.");
                $allMeetings = array_merge($allMeetings, $hostMeetings);
            } catch (\Throwable $e) {
                $this->warn("Error fetching recordings for host {$hostEmail}: " . $e->getMessage());
            }
        }

        $meetings = $allMeetings;

        try {

            $this->info("Total recorded meetings found on Zoom: " . count($meetings));

            $syncedCount = 0;
            $alreadyPresentCount = 0;
            $notFoundCount = 0;

            foreach ($meetings as $m) {
                $meetingId = (string)($m['id'] ?? '');
                $topic = trim($m['topic'] ?? '');
                $shareUrl = $m['share_url'] ?? null;
                $passcode = $m['recording_play_passcode'] ?? ($m['password'] ?? null);
                $recordingFiles = $m['recording_files'] ?? [];

                $videoFile = collect($recordingFiles)->first(function ($f) {
                    return strtoupper($f['file_type'] ?? '') === 'MP4';
                });

                // Find schedule by meeting ID
                $schedule = Schedule::where('zoom_meeting_id', $meetingId)->first();

                // Fallback by topic/class_name
                if (!$schedule && !empty($topic)) {
                    $schedule = Schedule::where('class_name', $topic)->orderBy('id', 'desc')->first();
                    if ($schedule) {
                        $schedule->update(['zoom_meeting_id' => $meetingId]);
                    }
                }

                if (!$schedule) {
                    $this->warn("No schedule found for Meeting ID: {$meetingId} (Topic: {$topic})");
                    $notFoundCount++;
                    continue;
                }

                // If schedule already has a valid recording
                if (!empty($schedule->zoom_recording_url)) {
                    $alreadyPresentCount++;
                    continue;
                }

                // Choose recording URL (cloud share url or direct video play url)
                $finalUrl = $shareUrl ?: ($videoFile['play_url'] ?? null);

                // If download requested and video file available
                if ($alsoDownload && $videoFile && !empty($videoFile['download_url'])) {
                    $cleanBatch = \Illuminate\Support\Str::slug($schedule->batch_name ?? 'Batch', '_');
                    $cleanClass = \Illuminate\Support\Str::slug($schedule->class_name ?? 'Class', '_');
                    $fileName   = "{$cleanBatch}_{$cleanClass}_{$schedule->id}.mp4";
                    $destDir    = public_path('assets/recordings');
                    $fullPath   = $destDir . DIRECTORY_SEPARATOR . $fileName;

                    try {
                        $this->line("Downloading MP4 for Schedule #{$schedule->id} ({$schedule->class_name})...");
                        $ok = $zoom->downloadRecordingFile($videoFile['download_url'], $fullPath, null);
                        if ($ok && file_exists($fullPath) && filesize($fullPath) > 0) {
                            $finalUrl = '/assets/recordings/' . rawurlencode($fileName);
                        }
                    } catch (\Throwable $ex) {
                        $this->warn("Local download failed for Schedule #{$schedule->id}: " . $ex->getMessage() . " - using cloud URL.");
                    }
                }

                $updateData = [
                    'status'                     => 'completed',
                    'zoom_recording_url'         => $finalUrl,
                    'zoom_recording_password'    => $passcode,
                    'zoom_recording_uploaded_at' => now(),
                ];
                if (Schedule::hasManualRecordingPasswordColumn()) {
                    $updateData['is_manual_recording_password'] = false;
                }
                $schedule->update($updateData);

                $this->info("SYNCED: Schedule #{$schedule->id} ({$schedule->class_name}) -> {$finalUrl}");
                $syncedCount++;
            }

            $this->newLine();
            $this->info("Sync Completed!");
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Total Meetings on Zoom', count($meetings)],
                    ['Newly Synced Schedules', $syncedCount],
                    ['Already Had Recording', $alreadyPresentCount],
                    ['Unmatched Zoom Meetings', $notFoundCount],
                ]
            );

            return 0;

        } catch (\Throwable $e) {
            $this->error("Sync Exception: " . $e->getMessage());
            return 1;
        }
    }
}
