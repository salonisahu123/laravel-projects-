<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use GuzzleHttp\Client;
use Firebase\JWT\JWT;
use Carbon\Carbon;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Illuminate\Support\Facades\Log;

class FirebaseNotificationController extends Controller
{
  


public function testNotification(Request $request)
{
   
    $request->validate([
        'title'         => 'required|string',
        'body'          => 'required|string',
        'android_sound' => 'nullable|string',
        'ios_sound'     => 'nullable|string',
        'topic'         => 'nullable|string',
        'token'         => 'nullable|string' // âœ… support direct device token also
    ]);


    
    $title         = $request->title;
    $body          = $request->body;
    $androidSound  = $request->android_sound ?? 'default';
    $iosSound      = $request->ios_sound ?? 'default';
    $topic         = $request->topic;
    $token         = $request->token;

    try {
        // ðŸ”‘ Load Firebase Service Account
        $serviceAccountPath = base_path(env('FIREBASE_SERVICE_ACCOUNT'));
        $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);

        $now = \Carbon\Carbon::now()->timestamp;
        $exp = $now + 3600;

        $payload = [
            "iss"   => $serviceAccount['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud"   => "https://oauth2.googleapis.com/token",
            "iat"   => $now,
            "exp"   => $exp,
        ];

        $jwt = \Firebase\JWT\JWT::encode($payload, $serviceAccount['private_key'], 'RS256');

        $client = new \GuzzleHttp\Client();
        $tokenResponse = $client->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]
        ]);

        $accessToken = json_decode($tokenResponse->getBody(), true)['access_token'];
        $firebaseProjectId = env('FIREBASE_PROJECT_ID');
        $messagingUrl = "https://fcm.googleapis.com/v1/projects/{$firebaseProjectId}/messages:send";

        // ðŸ”” Build notification payload
        $message = [
            "message" => [
                "notification" => [
                    "title" => $title,
                    "body"  => $body,
                ],
                "android" => [
                    "priority" => "high",
                    "notification" => [
                        "sound" => $androidSound
                    ],
                ],
                "apns" => [
                    "payload" => [
                        "aps" => [
                            "alert" => [
                                "title" => $title,
                                "body"  => $body
                            ],
                            "sound" => $iosSound
                        ]
                    ]
                ],
                "data" => [
                    "customKey" => "customValue"
                ]
            ]
        ];

        // âœ… Support Topic or Token
        if ($token) {
            $message['message']['token'] = $token;
        } elseif ($topic) {
            $message['message']['topic'] = $topic;
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Either token or topic is required.'
            ], 422);
        }

        $response = $client->post($messagingUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ],
            'json' => $message
        ]);

        $firebaseResponse = json_decode($response->getBody(), true);

   return response()->json([
    "data" => [
        "title"     => $title,
        "body"      => $body,
        "sound"     => $androidSound,
        "filePath"  => "/storage/emulated/0/Download/sample.pdf", 
    ],

]);


    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}

}