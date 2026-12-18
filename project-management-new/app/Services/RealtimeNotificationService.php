<?php

namespace App\Services;

use App\Models\UserFcmToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RealtimeNotificationService
{
    /**
     * Save in-app notifications into DB AND immediately dispatch Firebase Cloud Messaging (FCM HTTP v1)
     * real-time system push alerts to all registered devices of the recipients.
     */
    public static function notifyUsers(
        array $receiverIds,
        string $title,
        string $message,
        string $type = 'general',
        ?string $source = null,
        ?int $authId = null,
        ?int $companyId = null,
        ?int $reminderLevel = null
    ): void {
        $receiverIds = array_values(array_unique(array_filter(array_map('intval', $receiverIds))));
        if (empty($receiverIds)) {
            return;
        }

        $now = now();
        $rows = [];
        foreach ($receiverIds as $rid) {
            $row = [
                'auth_id'     => $authId ?: $rid,
                'receiver_id' => $rid,
                'company_id'  => $companyId,
                'title'       => $title,
                'message'     => $message,
                'type'        => $type,
                'source'      => $source,
                'is_read'     => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
            if ($reminderLevel !== null) {
                $row['reminder_level'] = $reminderLevel;
            }
            $rows[] = $row;
        }

        try {
            DB::table('notifications')->insert($rows);
        } catch (\Throwable $e) {
            Log::error('Notification DB insert failed: ' . $e->getMessage());
        }

        // Fire real-time Firebase Cloud Messaging push to all active devices of these users
        self::pushToUsers($receiverIds, $title, $message, $type, $source);
    }

    /**
     * Dispatch FCM HTTP v1 push notifications to registered browser/device tokens for the given user IDs.
     * Uses native PHP OpenSSL RS256 JWT (zero extra Composer dependencies).
     */
    public static function pushToUsers(
        array $receiverIds,
        string $title,
        string $message,
        string $type = 'general',
        ?string $source = null
    ): int {
        $receiverIds = array_values(array_unique(array_filter(array_map('intval', $receiverIds))));
        if (empty($receiverIds)) {
            return 0;
        }

        try {
            $tokens = UserFcmToken::whereIn('user_id', $receiverIds)->get();
            if ($tokens->isEmpty()) {
                return 0;
            }

            $accessToken = self::getGoogleAccessToken();
            $projectId   = config('firebase.project_id');
            if (!$accessToken || !$projectId) {
                return 0;
            }

            $endpoint = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
            $clickUrl = $source ?: '/dashboard';
            $sentCount = 0;

            foreach ($tokens as $tok) {
                $payload = [
                    'message' => [
                        'token'        => $tok->token,
                        'notification' => [
                            'title' => $title,
                            'body'  => mb_strimwidth(strip_tags($message), 0, 180, '...'),
                        ],
                        'data' => [
                            'title'  => $title,
                            'body'   => mb_strimwidth(strip_tags($message), 0, 180, '...'),
                            'type'   => $type,
                            'source' => $clickUrl,
                            'tag'    => $type . '_' . $tok->user_id,
                        ],
                        'webpush' => [
                            'fcm_options' => [
                                'link' => $clickUrl,
                            ],
                            'notification' => [
                                'icon' => '/assets/images/icons/icon.jpeg',
                            ],
                        ],
                    ],
                ];

                $resp = Http::withToken($accessToken)
                    ->timeout(5)
                    ->post($endpoint, $payload);

                if ($resp->successful()) {
                    $sentCount++;
                } elseif (in_array($resp->status(), [400, 404], true)) {
                    $errBody = (string)$resp->body();
                    if (stripos($errBody, 'UNREGISTERED') !== false || stripos($errBody, 'NOT_FOUND') !== false) {
                        $tok->delete();
                    }
                }
            }

            return $sentCount;
        } catch (\Throwable $e) {
            Log::warning('FCM push skipped/failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Mint & cache a short-lived Google OAuth2 access token from the Firebase Service Account JSON
     * for calling FCM HTTP v1 API directly.
     */
    private static function getGoogleAccessToken(): ?string
    {
        $credPath = config('firebase.credentials_path');
        if (!$credPath) {
            return null;
        }
        // Support relative paths from base_path()
        if (!file_exists($credPath) && file_exists(base_path($credPath))) {
            $credPath = base_path($credPath);
        }
        if (!file_exists($credPath) || !is_readable($credPath)) {
            return null;
        }

        return Cache::remember('fcm_oauth_access_token_' . md5($credPath), 3000, function () use ($credPath) {
            $sa = json_decode((string)file_get_contents($credPath), true);
            if (!is_array($sa) || empty($sa['client_email']) || empty($sa['private_key'])) {
                return null;
            }

            $now = time();
            $header = self::base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = self::base64UrlEncode(json_encode([
                'iss'   => $sa['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]));

            $signature = '';
            $ok = openssl_sign($header . '.' . $claims, $signature, $sa['private_key'], OPENSSL_ALGO_SHA256);
            if (!$ok) {
                return null;
            }

            $jwt = $header . '.' . $claims . '.' . self::base64UrlEncode($signature);

            $resp = Http::asForm()->timeout(6)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]);

            if ($resp->successful()) {
                return $resp->json('access_token');
            }
            return null;
        });
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
