<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use GuzzleHttp\Client;
use Firebase\JWT\JWT;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function sendTestNotification(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if (!$user->firebase_token) {
            return response()->json([
                'message' => 'Firebase token not available for this user.',
            ], 422);
        }

        $serviceAccountPath = base_path(env('FIREBASE_SERVICE_ACCOUNT'));
        $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);

        // Create JWT for OAuth2
        $now = Carbon::now()->timestamp;
        $exp = $now + 3600;

        $payload = [
            "iss" => $serviceAccount['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => "https://oauth2.googleapis.com/token",
            "iat" => $now,
            "exp" => $exp,
        ];

        $jwt = JWT::encode($payload, $serviceAccount['private_key'], 'RS256');

        // Exchange JWT for access token
        $client = new Client();
        $tokenResponse = $client->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]
        ]);

        $accessToken = json_decode($tokenResponse->getBody(), true)['access_token'];

        // Send the push notification
        $firebaseProjectId = env('FIREBASE_PROJECT_ID');
        $messagingUrl = "https://fcm.googleapis.com/v1/projects/{$firebaseProjectId}/messages:send";

        $message = [
            'message' => [
                'token' => $user->firebase_token,
                'notification' => [
                    'title' => 'Plan Reminder',
                    'body' => 'Your subscription plan is about to expire!',
                ],
                'android' => [
                    'priority' => 'high',
                ],
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                ],
                'data' => [
                    'customKey' => 'customValue'
                ],
            ]
        ];

        $response = $client->post($messagingUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ],
            'json' => $message
        ]);

        return response()->json([
            'message' => 'Notification sent successfully',
            'firebase_response' => json_decode($response->getBody(), true)
        ]);
    }
}
