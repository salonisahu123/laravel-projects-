<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Attendance;
use App\Models\Student;
use App\Services\ZoomAttendanceMatcher;
use App\Services\ZoomService;
use Illuminate\Support\Facades\DB;

class ZoomWebhookController extends Controller
{
    public function handle(Request $request, ZoomService $zoom, ZoomAttendanceMatcher $attendanceMatcher)
    {

        file_put_contents(
            storage_path('logs/zoom_test.log'),
            now() . " WEBHOOK HIT\n",
            FILE_APPEND
        );


        Log::info('Zoom Webhook Payload', $request->all());

        $event = $request->input('event');

        /*
    |--------------------------------------------------------------------------
    | URL Validation
    |--------------------------------------------------------------------------
    */
        if ($event === 'endpoint.url_validation') {

            $plainToken = $request->input('payload.plainToken');

            $encryptedToken = hash_hmac(
                'sha256',
                $plainToken,
                config('services.zoom.webhook_secret')
            );

            Log::info('Webhook Secret', [
                'secret' => config('services.zoom.webhook_secret')
            ]);

            Log::info('Encrypted Token', [
                'plainToken' => $plainToken,
                'encryptedToken' => $encryptedToken
            ]);

            return response()->json([
                'plainToken'      => $plainToken,
                'encryptedToken'  => $encryptedToken,
            ]);
        }

        Log::info('Webhook Event', [
            'event' => $event,
            'payload' => $request->all(),
        ]);

        /*
    |--------------------------------------------------------------------------
    | Meeting Started
    |--------------------------------------------------------------------------
    */
        if ($event === 'meeting.started') {

            $meetingId = $request->input('payload.object.id');

            Log::info('Meeting Started Received', [
                'meeting_id' => $meetingId
            ]);

            $schedule = Schedule::where('zoom_meeting_id', $meetingId)->first();

            Log::info('Schedule Lookup', [
                'meeting_id' => $meetingId,
                'schedule_found' => $schedule ? true : false,
            ]);

            if ($schedule) {

                $schedule->update([
                    'is_started' => true,
                    'started_at' => now(),
                ]);

                Log::info('Schedule Updated', [
                    'schedule_id' => $schedule->id,
                ]);
            } else {

                Log::warning('Schedule not found', [
                    'meeting_id' => $meetingId,
                ]);
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Meeting Ended
    |--------------------------------------------------------------------------
    */
        /*
|--------------------------------------------------------------------------
| Meeting Ended
|--------------------------------------------------------------------------
*/
        if ($event === 'meeting.ended') {

            $meetingId = $request->input('payload.object.id');

            Log::info('Meeting Ended', [
                'meeting_id' => $meetingId,
            ]);

            $schedule = Schedule::where(
                'zoom_meeting_id',
                $meetingId
            )->first();

            if (!$schedule) {

                Log::warning('Schedule not found for ended meeting', [
                    'meeting_id' => $meetingId,
                ]);

                return response()->json([
                    'success' => true,
                ]);
            }
               
            

            // Meeting is no longer running, mark as completed
            $schedule->update([
                'is_started' => false,
                'status' => 'completed'
            ]);

            try {
                $participantsResponse = [];
                try {
                    $participantsResponse = $zoom->getMeetingParticipants($meetingId);
                } catch (\Exception $e) {
                    Log::error('Zoom API Failed to get participants', [
                        'meeting_id' => $meetingId,
                        'error' => $e->getMessage()
                    ]);
                }

                $participants = $participantsResponse['participants'] ?? [];

                // Retry once after 3 seconds if Zoom returned 0 participants (report generation latency)
                if (empty($participants)) {
                    sleep(3);
                    try {
                        $retryResponse = $zoom->getMeetingParticipants($meetingId);
                        if (!empty($retryResponse['participants'])) {
                            $participants = $retryResponse['participants'];
                            Log::info('Zoom Participants Retry Succeeded', [
                                'meeting_id' => $meetingId,
                                'participant_count' => count($participants),
                            ]);
                        }
                    } catch (\Exception $e) {
                        Log::warning('Zoom Participants Retry Notice', ['error' => $e->getMessage()]);
                    }
                }

                Log::info('Zoom Participants Fetched', [
                    'meeting_id' => $meetingId,
                    'schedule_id' => $schedule->id,
                    'participant_count' => count($participants),
                ]);

                $students = Student::where(
                    'batch_id',
                    $schedule->batch_id
                )
                    ->where('status', 'active')
                    ->get();

                Log::info('Students Loaded For Attendance', [
                    'schedule_id' => $schedule->id,
                    'batch_id' => $schedule->batch_id,
                    'student_count' => $students->count(),
                ]);
                $attendanceMatches = $attendanceMatcher->matchParticipants($students, $participants);

                // Determine scheduled class duration in seconds (Default 1 hour = 3600 seconds)
                $classDurationSeconds = 3600;
                if (!empty($schedule->batch_id)) {
                    $dayOfWeek = \Carbon\Carbon::parse($schedule->schedule_date)->format('D');
                    $batchSched = \Illuminate\Support\Facades\DB::table('batch_schedules')
                        ->where('batch_id', $schedule->batch_id)
                        ->where('day', $dayOfWeek)
                        ->first();

                    if ($batchSched && !empty($batchSched->start_time) && !empty($batchSched->end_time)) {
                        $startTime = \Carbon\Carbon::parse($batchSched->start_time);
                        $endTime = \Carbon\Carbon::parse($batchSched->end_time);
                        $diff = $endTime->diffInSeconds($startTime);
                        if ($diff >= 600) {
                            $classDurationSeconds = $diff;
                        }
                    }
                }

                foreach ($students as $student) {
                    $studentMatch = $attendanceMatches[$student->id] ?? [
                        'participants' => [],
                        'matched_by' => null,
                    ];
                    $matchedSessions = collect($studentMatch['participants']);
                    $matchedCriteria = $studentMatch['matched_by'];

                    // Zoom participant duration is in seconds. Sum up all sessions if they dropped and rejoined.
                    $totalDurationSeconds = (int) $matchedSessions->sum('duration');
                    $totalDurationMinutes = (int) round($totalDurationSeconds / 60);

                    // Earliest join time & latest leave time
                    $joinTime = null;
                    $leaveTime = null;
                    if ($matchedSessions->isNotEmpty()) {
                        $firstJoin = $matchedSessions->pluck('join_time')->filter()->sort()->first();
                        $lastLeave = $matchedSessions->pluck('leave_time')->filter()->sortDesc()->first();
                        if ($firstJoin) $joinTime = \Carbon\Carbon::parse($firstJoin);
                        if ($lastLeave) $leaveTime = \Carbon\Carbon::parse($lastLeave);
                    }

                    // Calculate daily attendance percentage against scheduled class duration (e.g. 1 hour = 3600s)
                    $attendancePercentage = 0.0;
                    if ($classDurationSeconds > 0 && $totalDurationSeconds > 0) {
                        $attendancePercentage = (float) round(min(100, ($totalDurationSeconds / $classDurationSeconds) * 100), 1);
                    }

                    $existingAttendance = Attendance::where('schedule_id', $schedule->id)
                        ->where('student_id', $student->id)
                        ->first();

                    $matchedByZoom = ($matchedSessions->count() > 0 && $totalDurationSeconds >= 60);
                    $preservedPortalJoin = !$matchedByZoom
                        && $existingAttendance
                        && $existingAttendance->is_present
                        && $existingAttendance->matched_by === 'portal_join';

                    // Consider them Present if they were matched in Zoom (>= 60s) or joined via the student portal button
                    $isPresent = $matchedByZoom || $preservedPortalJoin;
                    $finalMatchedBy = $matchedByZoom
                        ? ($matchedCriteria ?? 'zoom')
                        : ($preservedPortalJoin ? 'portal_join' : null);

                    if ($preservedPortalJoin && !$joinTime) {
                        $joinTime = $existingAttendance->join_time;
                    }

                    Attendance::updateOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'student_id'  => $student->id,
                        ],
                        [
                            'is_present'            => $isPresent,
                            'duration_seconds'      => $totalDurationSeconds,
                            'duration_minutes'      => $totalDurationMinutes,
                            'attendance_percentage' => $attendancePercentage,
                            'matched_by'            => $finalMatchedBy,
                            'join_time'             => $joinTime,
                            'leave_time'            => $leaveTime,
                        ]
                    );

                    Log::info('Attendance Processed', [
                        'schedule_id'           => $schedule->id,
                        'student_id'            => $student->id,
                        'student_code'          => $student->student_id,
                        'student_email'         => $student->email,
                        'is_present'            => $isPresent,
                        'duration_minutes'      => $totalDurationMinutes,
                        'attendance_percentage' => $attendancePercentage,
                        'matched_by'            => $matchedCriteria,
                    ]);

                    // If present, automatically resolve any unread absent alerts
                    if ($isPresent) {
                        \DB::table('attendance_alerts')
                            ->where('student_id', $student->id)
                            ->update(['is_read' => true]);
                    }

                    // Point 17: 2 days absent alert to Admin (only generated when Zoom actually returned participants)
                    if (!$isPresent && count($participants) > 0) {
                        $lastAttendances = Attendance::where('student_id', $student->id)
                            ->orderBy('created_at', 'desc')
                            ->take(2)
                            ->get();

                        if ($lastAttendances->count() == 2 && $lastAttendances->every(fn($a) => $a->is_present == false)) {
                            // Check if an unread alert already exists
                            $existingAlert = \DB::table('attendance_alerts')
                                ->where('student_id', $student->id)
                                ->where('is_read', false)
                                ->first();

                            if (!$existingAlert) {
                                \DB::table('attendance_alerts')->insert([
                                    'student_id' => $student->id,
                                    'batch_id' => $schedule->batch_id,
                                    'absent_count' => 2,
                                    'is_read' => false,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            } else {
                                \DB::table('attendance_alerts')
                                    ->where('id', $existingAlert->id)
                                    ->increment('absent_count');
                            }
                        }
                    }
                }

                // Update schedule status to completed
                $schedule->update([
                    'status' => 'completed',
                ]);
                
                Log::info('Schedule Status Updated to Completed', [
                    'schedule_id' => $schedule->id,
                ]);

            } catch (\Throwable $e) {

                Log::error('Zoom Attendance Failed', [
                    'meeting_id' => $meetingId,
                    'schedule_id' => $schedule->id ?? null,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }
        /*
        |--------------------------------------------------------------------------
        | Recording Completed
        |--------------------------------------------------------------------------
        */
        if ($event === 'recording.completed') {
            @set_time_limit(600);
            @ignore_user_abort(true);

            $payloadObject  = $request->input('payload.object', []);
            $meetingId      = $payloadObject['id'] ?? $request->input('payload.object.id');
            $downloadToken  = $request->input('download_token');
            $recordingFiles = $payloadObject['recording_files'] ?? [];
            $meetingTopic   = trim($payloadObject['topic'] ?? '');

            Log::info('Zoom Recording Completed Webhook Received', [
                'meeting_id' => $meetingId,
                'topic'      => $meetingTopic,
                'files'      => count($recordingFiles),
            ]);

            // 1. Find Schedule by Zoom Meeting ID
            $schedule = null;
            if (!empty($meetingId)) {
                $schedule = Schedule::where('zoom_meeting_id', (string)$meetingId)->first();
            }

            // 2. Fallback: If not found by meeting ID, try matching by Topic / Class Name
            if (!$schedule && !empty($meetingTopic)) {
                $schedule = Schedule::where('class_name', $meetingTopic)
                    ->orderBy('id', 'desc')
                    ->first();

                if ($schedule) {
                    Log::info('Schedule matched by class topic fallback', [
                        'topic'       => $meetingTopic,
                        'schedule_id' => $schedule->id,
                        'meeting_id'  => $meetingId,
                    ]);
                    $schedule->update(['zoom_meeting_id' => $meetingId]);
                }
            }

            if (!$schedule) {
                Log::warning('Schedule not found for completed recording', [
                    'meeting_id' => $meetingId,
                    'topic'      => $meetingTopic,
                ]);

                return response()->json(['success' => true]);
            }

            try {
                // Find MP4 video file from webhook payload
                $videoFile = collect($recordingFiles)->first(function ($file) {
                    return strtoupper($file['file_type'] ?? '') === 'MP4';
                });

                $cloudShareUrl = $payloadObject['share_url'] ?? ($videoFile['play_url'] ?? null);
                $recordingPasscode = $payloadObject['recording_play_passcode'] ?? ($payloadObject['password'] ?? null);

                // STEP 1: IMMEDIATELY save Zoom Cloud share URL to database so recording is never lost
                $hasManualPasscodeCol = Schedule::hasManualRecordingPasswordColumn();
                if (!empty($cloudShareUrl)) {
                    $step1Data = [
                        'status'                     => 'completed',
                        'zoom_recording_url'         => $cloudShareUrl,
                        'zoom_recording_password'    => $recordingPasscode,
                        'zoom_recording_uploaded_at' => now(),
                    ];
                    if ($hasManualPasscodeCol) {
                        $step1Data['is_manual_recording_password'] = false;
                    }
                    $schedule->update($step1Data);

                    Log::info('Schedule immediately updated with Zoom Cloud recording URL', [
                        'schedule_id' => $schedule->id,
                        'url'         => $cloudShareUrl,
                    ]);
                }

                // If no MP4 file download URL is present, we stop here (Cloud URL already saved)
                if (!$videoFile || empty($videoFile['download_url'])) {
                    Log::warning('No completed MP4 file found in payload, cloud URL retained', [
                        'meeting_id'  => $meetingId,
                        'schedule_id' => $schedule->id,
                    ]);
                    return response()->json(['success' => true]);
                }

                // STEP 2: Attempt local download to public/assets/recordings
                $cleanBatchName = \Illuminate\Support\Str::slug($schedule->batch_name ?? 'Batch', '_');
                $cleanClassName = \Illuminate\Support\Str::slug($schedule->class_name ?? 'Class', '_');
                $fileName       = "{$cleanBatchName}_{$cleanClassName}_{$schedule->id}.mp4";

                $storageDir = public_path('assets/recordings');
                if (!is_dir($storageDir)) {
                    mkdir($storageDir, 0755, true);
                }
                $fullPath = $storageDir . DIRECTORY_SEPARATOR . $fileName;

                $downloadSuccess = false;

                // Attempt 2A: Download using Webhook Token
                try {
                    $downloadSuccess = $zoom->downloadRecordingFile(
                        $videoFile['download_url'],
                        $fullPath,
                        $downloadToken
                    );
                } catch (\Throwable $webhookEx) {
                    Log::warning('Webhook download attempt failed. Trying OAuth API fallback...', [
                        'meeting_id' => $meetingId,
                        'error'      => $webhookEx->getMessage(),
                    ]);

                    // Attempt 2B: Fresh Server-to-Server OAuth API download
                    try {
                        $apiRecordings = $zoom->getMeetingRecordings($meetingId);
                        $apiVideo = collect($apiRecordings['recording_files'] ?? [])->first(function ($file) {
                            return strtoupper($file['file_type'] ?? '') === 'MP4';
                        });

                        if ($apiVideo && !empty($apiVideo['download_url'])) {
                            $downloadSuccess = $zoom->downloadRecordingFile(
                                $apiVideo['download_url'],
                                $fullPath,
                                null
                            );
                        }
                    } catch (\Throwable $oauthEx) {
                        Log::warning('OAuth download fallback also failed: ' . $oauthEx->getMessage());
                    }
                }

                // If local download succeeded, switch to local URL
                if ($downloadSuccess && file_exists($fullPath) && filesize($fullPath) > 0) {
                    $relativeUrl = '/assets/recordings/' . rawurlencode($fileName);

                    $step2Data = [
                        'status'                     => 'completed',
                        'zoom_recording_url'         => $relativeUrl,
                        'zoom_recording_password'    => $recordingPasscode,
                        'zoom_recording_uploaded_at' => now(),
                    ];
                    if ($hasManualPasscodeCol) {
                        $step2Data['is_manual_recording_password'] = false;
                    }
                    $schedule->update($step2Data);

                    Log::info('Local MP4 saved and schedule updated with local relative URL', [
                        'schedule_id' => $schedule->id,
                        'url'         => $relativeUrl,
                        'file_size'   => filesize($fullPath),
                    ]);
                } else {
                    Log::info('Local download did not complete; Cloud Share URL remains active in DB', [
                        'schedule_id' => $schedule->id,
                        'url'         => $schedule->zoom_recording_url,
                    ]);
                }

            } catch (\Throwable $e) {
                Log::error('Zoom Recording Save Failed', [
                    'meeting_id'  => $meetingId,
                    'schedule_id' => $schedule->id ?? null,
                    'error'       => $e->getMessage(),
                    'trace'       => $e->getTraceAsString(),
                ]);
            }

            return response()->json(['success' => true]);
        }
    }
}



