<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'portal_sync' => [
    'token' => env('PORTAL_SYNC_API_TOKEN'),
    ],

'github_portal_sync' => [
    'token' => env('GITHUB_PORTAL_SYNC_TOKEN'),
    'owner' => env('GITHUB_PORTAL_SYNC_OWNER', 'anjali-sisodiya'),
    'repo' => env('GITHUB_PORTAL_SYNC_REPO', 'heal-portal-automation'),
    'workflow' => env('GITHUB_PORTAL_SYNC_WORKFLOW', 'portal-sync.yml'),
    'branch' => env('GITHUB_PORTAL_SYNC_BRANCH', 'main'),
],

];
