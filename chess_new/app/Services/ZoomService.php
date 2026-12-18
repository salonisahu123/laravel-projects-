<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ZoomService
{

    public function getZakToken()
    {
        $token = $this->generateAccessToken();

        $response = Http::withoutVerifying()->withToken($token)
            ->get('https://api.zoom.us/v2/users/' . config('services.zoom.host_email') . '/token?type=zak');

        if (!$response->successful()) {
            throw new Exception('Unable to fetch ZAK token.');
        }

        return $response->json()['token'];
    }
    public function generateAccessToken()
    {
        $response = Http::withoutVerifying()->withBasicAuth(
            config('services.zoom.client_id'),
            config('services.zoom.client_secret')
        )->post(
            'https://zoom.us/oauth/token?grant_type=account_credentials&account_id='
                . config('services.zoom.account_id')
        );

        if (!$response->successful()) {
            throw new Exception(
                $response->json('reason') ?? 'Unable to generate Zoom access token.'
            );
        }

        return $response->json()['access_token'];
    }

    /**
     * Create Zoom Meeting
     */
    public function createMeeting(array $data)
    {
        $token = $this->generateAccessToken();
        $hostEmail = !empty($data['host_email']) ? $data['host_email'] : config('services.zoom.host_email');

        $meetingPayload = [
            'topic' => $data['topic'],
            'type' => 2,
            'start_time' => $data['start_time'],
            'duration' => $data['duration'],
            'timezone' => 'Asia/Kolkata',
            'agenda' => $data['agenda'] ?? '',

            'settings' => [
                'host_video' => true,
                'participant_video' => true,
                'join_before_host' => false,
                'waiting_room' => false,
                'auto_recording' => 'cloud',
                'approval_type' => 2,
                'mute_upon_entry' => true,
            ],
        ];

        $response = Http::withoutVerifying()->withToken($token)
            ->post('https://api.zoom.us/v2/users/' . $hostEmail . '/meetings', $meetingPayload);

        // Fallback: If custom coach host email failed (e.g. user not added or registered in Zoom), retry with default host_email
        if (!$response->successful() && !empty($data['host_email']) && $data['host_email'] !== config('services.zoom.host_email')) {
            Log::warning("Zoom createMeeting failed for coach email {$data['host_email']}: " . $response->body() . ". Retrying with default host_email.");
            $fallbackResponse = Http::withoutVerifying()->withToken($token)
                ->post('https://api.zoom.us/v2/users/' . config('services.zoom.host_email') . '/meetings', $meetingPayload);

            if ($fallbackResponse->successful()) {
                return $fallbackResponse->json();
            }
        }

        if (!$response->successful()) {
            throw new Exception($response->body());
        }

        return $response->json();
    }


    public function createRecurringMeeting(array $data)
    {
        $token = $this->generateAccessToken();
        $hostEmail = !empty($data['host_email']) ? $data['host_email'] : config('services.zoom.host_email');

        $recurringPayload = [
            'topic' => $data['topic'],
            'type' => 8, // Recurring meeting with no fixed time
            'timezone' => 'Asia/Kolkata',
            'agenda' => $data['agenda'] ?? '',
            'recurrence' => [
                'type' => 1,           // Daily recurrence
                'repeat_interval' => 1,
                'end_times' => 1,
            ],
            'settings' => [
                'host_video' => true,
                'participant_video' => true,
                'join_before_host' => false,
                'waiting_room' => false,
                'auto_recording' => 'cloud',
                'approval_type' => 2,
                'mute_upon_entry' => true,
            ],
        ];

        $response = Http::withoutVerifying()->withToken($token)
            ->post('https://api.zoom.us/v2/users/' . $hostEmail . '/meetings', $recurringPayload);

        // Fallback to default host_email if coach email fails
        if (!$response->successful() && !empty($data['host_email']) && $data['host_email'] !== config('services.zoom.host_email')) {
            Log::warning("Zoom createRecurringMeeting failed for coach email {$data['host_email']}: " . $response->body() . ". Retrying with default host_email.");
            $fallbackResponse = Http::withoutVerifying()->withToken($token)
                ->post('https://api.zoom.us/v2/users/' . config('services.zoom.host_email') . '/meetings', $recurringPayload);

            if ($fallbackResponse->successful()) {
                return $fallbackResponse->json();
            }
        }

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response->json();
    }
    /**
     * Get all participants of a completed Zoom meeting.
     */
    public function getMeetingParticipants($meetingId)
    {
        $token = $this->generateAccessToken();

        $participants = [];
        $nextPageToken = null;

        do {
            $query = [
                'page_size' => 300,
            ];

            if ($nextPageToken) {
                $query['next_page_token'] = $nextPageToken;
            }

            $response = Http::withoutVerifying()->withToken($token)
                ->get(
                    "https://api.zoom.us/v2/past_meetings/{$meetingId}/participants",
                    $query
                );

            if (!$response->successful()) {
                Log::error('Zoom Past Participants API Failed', [
                    'meeting_id' => $meetingId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new Exception($response->body());
            }

            $data = $response->json();

            $participants = array_merge(
                $participants,
                $data['participants'] ?? []
            );

            $nextPageToken = $data['next_page_token'] ?? null;
        } while ($nextPageToken);

        Log::info('Zoom Past Participants Fetched', [
            'meeting_id' => $meetingId,
            'count' => count($participants),
        ]);

        return [
            'participants' => $participants,
        ];
    }

    public function deleteMeeting($meetingId)
    {
        $token = $this->generateAccessToken();

        $response = Http::withoutVerifying()->withToken($token)
            ->delete(
                "https://api.zoom.us/v2/meetings/{$meetingId}"
            );

        if (!$response->successful()) {
            throw new Exception($response->body());
        }

        return true;
    }

    public function getMeeting($meetingId)
    {
        $token = $this->generateAccessToken();

        $response = Http::withoutVerifying()->withToken($token)
            ->get(
                "https://api.zoom.us/v2/meetings/{$meetingId}"
            );

        if (!$response->successful()) {
            throw new Exception($response->body());
        }

        return $response->json();
    }

    public function updateMeeting($meetingId, array $data)
    {
        $token = $this->generateAccessToken();

        $payload = [
            'timezone' => 'Asia/Kolkata',
        ];

        if (!empty($data['topic'])) {
            $payload['topic'] = $data['topic'];
        }
        if (!empty($data['start_time'])) {
            $payload['start_time'] = $data['start_time'];
        }
        if (isset($data['duration'])) {
            $payload['duration'] = (int) $data['duration'];
        }

        $response = Http::withoutVerifying()->withToken($token)
            ->patch("https://api.zoom.us/v2/meetings/{$meetingId}", $payload);

        if (!$response->successful()) {
            Log::error('Zoom updateMeeting API Failed', [
                'meeting_id' => $meetingId,
                'status' => $response->status(),
                'response' => $response->body(),
                'payload' => $payload,
            ]);
            throw new Exception('Zoom API error: ' . ($response->json('message') ?? $response->body()));
        }

        Log::info('Zoom updateMeeting API Success', [
            'meeting_id' => $meetingId,
            'payload' => $payload,
        ]);

        return true;
    }

    public function getMeetingRecordings($meetingId)
    {
        $token = $this->generateAccessToken();

        $response = Http::withoutVerifying()->withToken($token)
            ->get(
                "https://api.zoom.us/v2/meetings/{$meetingId}/recordings",
                [
                    'include_fields' => 'download_access_token',
                ]
            );

        if (!$response->successful()) {
            Log::error('Zoom Recordings API Failed', [
                'meeting_id' => $meetingId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new Exception(
                'Unable to fetch Zoom recordings: ' . $response->body()
            );
        }

        return $response->json();
    }

    public function downloadRecordingFile(
        string $downloadUrl,
        string $destinationPath,
        ?string $downloadToken = null
    ): bool {
        Log::info('RECORDING DOWNLOAD: Starting', [
            'url_preview' => substr($downloadUrl, 0, 120) . '...',
            'has_token'   => !empty($downloadToken),
            'destination' => $destinationPath,
        ]);

        $token = $downloadToken ?: $this->generateAccessToken();

        if (empty($token)) {
            throw new \Exception('Zoom recording download token is missing.');
        }

        $separator = str_contains($downloadUrl, '?') ? '&' : '?';
        $authenticatedUrl = $downloadUrl . $separator . 'access_token=' . $token;

        $dir = dirname($destinationPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->accept('*/*')
                ->timeout(1800)
                ->connectTimeout(60)
                ->withOptions([
                    'allow_redirects' => [
                        'max'             => 10,
                        'strict'          => true,
                        'referer'         => true,
                        'track_redirects' => true,
                    ],
                    'sink' => $destinationPath,
                ])
                ->get($authenticatedUrl);

        } catch (\Throwable $e) {
            if (file_exists($destinationPath)) {
                @unlink($destinationPath);
            }
            Log::error('RECORDING DOWNLOAD: HTTP exception', [
                'error' => $e->getMessage(),
            ]);

            throw new \Exception('Unable to connect to Zoom recording server: ' . $e->getMessage());
        }

        if (!$response->successful()) {
            $errorPreview = '';
            if (file_exists($destinationPath)) {
                $errorPreview = file_get_contents($destinationPath, false, null, 0, 500);
                @unlink($destinationPath);
            }

            Log::error('RECORDING DOWNLOAD: Zoom HTTP error', [
                'status'       => $response->status(),
                'body_preview' => $errorPreview,
            ]);

            throw new \Exception("Zoom recording download failed. HTTP status: {$response->status()}");
        }

        if (!file_exists($destinationPath) || filesize($destinationPath) === 0) {
            if (file_exists($destinationPath)) {
                @unlink($destinationPath);
            }
            throw new \Exception('Downloaded file is empty or missing.');
        }

        $handle = fopen($destinationPath, 'rb');
        $header = fread($handle, 16);
        fclose($handle);

        $isMp4 = (strlen($header) >= 8 && substr($header, 4, 4) === 'ftyp');

        if (!$isMp4) {
            $preview = file_get_contents($destinationPath, false, null, 0, 500);
            @unlink($destinationPath);

            Log::error('RECORDING DOWNLOAD: Downloaded file is not an MP4 (received HTML/JSON)', [
                'body_preview' => $preview,
            ]);

            throw new \Exception('Zoom returned an HTML/error page instead of an MP4 recording.');
        }

        Log::info('RECORDING DOWNLOAD: Valid MP4 downloaded successfully', [
            'file_size' => filesize($destinationPath),
        ]);

        return true;
    }


    // public function downloadRecordingFile(string $downloadUrl, string $providedToken = null): string
    // {
    //     Log::info('RECORDING DOWNLOAD: Fetching file URL', [
    //         'url_preview' => substr($downloadUrl, 0, 80) . '...',
    //     ]);

    //     // For Zoom webhook_download URLs, we must use the download_token from the webhook payload
    //     // For regular Zoom API download URLs, we use the API access token
    //     if ($providedToken) {
    //         // Webhook download URL - use the download_token as Bearer token
    //         $response = Http::withToken($providedToken)
    //             ->timeout(300)
    //             ->withOptions(['sink' => null, 'allow_redirects' => true])
    //             ->get($downloadUrl);
    //     } else {
    //         // Regular API download URL - use access token
    //         $accessToken = $this->generateAccessToken();
    //         $response = Http::withToken($accessToken)
    //             ->timeout(300)
    //             ->withOptions(['allow_redirects' => true])
    //             ->get($downloadUrl);
    //     }

    //     if (!$response->successful()) {
    //         Log::error('RECORDING DOWNLOAD: HTTP request failed', [
    //             'status' => $response->status(),
    //             'body_preview' => substr($response->body(), 0, 300),
    //         ]);
    //         throw new Exception('Failed to download recording: ' . $response->status());
    //     }

    //     $body = $response->body();
    //     $sizeInMb = round(strlen($body) / 1024 / 1024, 2);

    //     Log::info('RECORDING DOWNLOAD: File downloaded successfully', [
    //         'size_mb' => $sizeInMb,
    //     ]);

    //     if ($sizeInMb < 0.5) {
    //         Log::warning('RECORDING DOWNLOAD: File suspiciously small - may be incomplete', [
    //             'size_mb' => $sizeInMb,
    //             'body_preview' => substr($body, 0, 200),
    //         ]);
    //     }

    //     return $body;
    // }
    
    
//     public function downloadRecordingFile(
//     string $downloadUrl,
//     string $destinationPath,
//     ?string $downloadToken = null
// ): bool {
//     Log::info('RECORDING DOWNLOAD: Starting', [
//         'url_preview' => substr($downloadUrl, 0, 120) . '...',
//         'has_token'   => !empty($downloadToken),
//         'destination' => $destinationPath,
//     ]);

//     // 1. Determine Token: Webhooks provide download_token, otherwise fallback to Server-to-Server OAuth
//     $token = $downloadToken ?: $this->generateAccessToken();

//     if (empty($token)) {
//         throw new \Exception('No valid Zoom download token available.');
//     }

//     // 2. Append access_token to the query string so auth persists across 302 redirects
//     $separator = str_contains($downloadUrl, '?') ? '&' : '?';
//     $authenticatedUrl = $downloadUrl . $separator . 'access_token=' . $token;

//     // Ensure target directory exists
//     $dir = dirname($destinationPath);
//     if (!is_dir($dir)) {
//         mkdir($dir, 0755, true);
//     }

//     // 3. Stream download directly to file (sink)
//     try {
//         $response = Http::withOptions([
//                 'allow_redirects' => [
//                     'max'       => 10,
//                     'strict'    => true,
//                     'referer'   => true,
//                 ],
//                 'sink' => $destinationPath,
//             ])
//             ->connectTimeout(60)
//             ->timeout(1800)
//             ->get($authenticatedUrl);

//     } catch (\Throwable $e) {
//         if (file_exists($destinationPath)) {
//             @unlink($destinationPath);
//         }
//         Log::error('RECORDING DOWNLOAD: HTTP Exception', ['error' => $e->getMessage()]);
//         throw new \Exception('Unable to download Zoom recording: ' . $e->getMessage());
//     }

//     if (!$response->successful()) {
//         if (file_exists($destinationPath)) {
//             @unlink($destinationPath);
//         }
//         throw new \Exception('Failed to download recording. HTTP status: ' . $response->status());
//     }

//     // 4. Validate that the downloaded file is a binary MP4 and not HTML
//     $handle = fopen($destinationPath, 'rb');
//     $header = fread($handle, 16);
//     fclose($handle);

//     // Check for MP4 'ftyp' box signature at byte offset 4
//     $isMp4 = (strlen($header) >= 8 && substr($header, 4, 4) === 'ftyp');

//     if (!$isMp4) {
//         $preview = file_get_contents($destinationPath, false, null, 0, 500);
//         @unlink($destinationPath); // Delete invalid file immediately

//         Log::error('RECORDING DOWNLOAD: File is not a valid MP4 (received HTML/Error)', [
//             'body_preview' => $preview,
//         ]);

//         throw new \Exception('Zoom returned an HTML/error page instead of an MP4 recording.');
//     }

//     Log::info('RECORDING DOWNLOAD: Valid MP4 downloaded successfully', [
//         'file_size' => filesize($destinationPath),
//     ]);

//     return true;
// }
}
