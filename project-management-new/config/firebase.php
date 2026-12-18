<?php

return [
    'api_key'             => env('FIREBASE_API_KEY', 'AIzaSyAaIpOAqR06jEuxMWPQqrR31nnkMTfC97A'),
    'auth_domain'         => env('FIREBASE_AUTH_DOMAIN', 'project-management-90c49.firebaseapp.com'),
    'project_id'          => env('FIREBASE_PROJECT_ID', 'project-management-90c49'),
    'storage_bucket'      => env('FIREBASE_STORAGE_BUCKET', 'project-management-90c49.firebasestorage.app'),
    'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID', '891673503741'),
    'app_id'              => env('FIREBASE_APP_ID', '1:891673503741:web:a3d86b0456f0417a38db94'),

    // Optional: Web Push VAPID public key from Firebase Console -> Project Settings -> Cloud Messaging -> Web Push certificates
    'vapid_key'           => env('FIREBASE_VAPID_KEY', ''),

    // Optional: Service Account JSON file path for server-to-device background push (FCM HTTP v1 API)
    // Download from Firebase Console -> Project Settings -> Service accounts -> Generate new private key
    // Save at: storage/app/firebase-service-account.json
    'credentials_path'    => env('FIREBASE_CREDENTIALS', storage_path('app/firebase-service-account.json')),
];
