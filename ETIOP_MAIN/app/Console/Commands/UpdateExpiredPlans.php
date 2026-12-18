<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Shop;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Firebase\JWT\JWT;

class UpdateExpiredPlans extends Command
{
    protected $signature = 'plans:update-expired';
    protected $description = 'Update user status for expired plans and send notification 7 days before expiry';

    public function handle()
    {
        // 1. Notify users whose plans are expiring within 7 days
        $expiringSoonUsers = Shop::where('payment_status', 'active')
            ->whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addDays(7)])
            ->get();

        foreach ($expiringSoonUsers as $user) {
            if ($user->firebase_token) {
                try {
                    $this->sendFirebaseNotification($user->firebase_token, [
                        'title' => '⚠️ Plan Expiry Notice',
                        'body'  => 'Your plan will expire soon. Please upgrade your plan. If you don’t upgrade, your service will be stopped.'
                    ]);

                    $this->info("Notification sent to user ID {$user->id}");
                } catch (\Exception $e) {
                    $this->error("Failed to notify user ID {$user->id}: " . $e->getMessage());
                }
            }
        }

        // 2. Deactivate users whose plan has already expired
        $expiredUsers = Shop::where('payment_status', 'active')
            ->where('expiry_date', '<', Carbon::now())
            ->get();

        foreach ($expiredUsers as $user) {
            $user->payment_status = 'inactive';
            $user->expiry_date = null;
            $user->save();

            $this->info("User ID {$user->id} marked as inactive.");
        }

        $this->info('Plan update & notification task completed.');
    }

    private function sendFirebaseNotification($firebaseToken, $notification)
    {
        $serviceAccountPath = base_path(env('FIREBASE_SERVICE_ACCOUNT'));
        $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);

        $now = now()->timestamp;
        $exp = $now + 3600;

        $payload = [
            "iss"   => $serviceAccount['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud"   => "https://oauth2.googleapis.com/token",
            "iat"   => $now,
            "exp"   => $exp,
        ];

        $jwt = JWT::encode($payload, $serviceAccount['private_key'], 'RS256');

        $client = new Client();
        $tokenResponse = $client->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]
        ]);

        $accessToken = json_decode($tokenResponse->getBody(), true)['access_token'];
        $firebaseProjectId = env('FIREBASE_PROJECT_ID');

        $message = [
            'message' => [
                'token' => $firebaseToken,
                'notification' => $notification,
                'android' => ['priority' => 'high'],
                'apns' => ['headers' => ['apns-priority' => '10']],
                'data' => [
                    'type' => 'plan_expiry_reminder',
                    'action' => 'renew'
                ],
            ]
        ];

        $client->post("https://fcm.googleapis.com/v1/projects/{$firebaseProjectId}/messages:send", [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ],
            'json' => $message
        ]);
    }
}
