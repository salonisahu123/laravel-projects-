<?php

$collection = [
    'info' => [
        'name' => 'Etiop Captain / Driver Mobile Application APIs',
        'description' => "Complete Postman Collection for Etiop Captain / Driver Mobile Application Backend REST APIs.\n\nModules:\n- 1. Authentication & Onboarding (Guest)\n- 2. Session & FCM Management\n- 3. KYC & Document Verification\n- 4. Captain Profile\n- 5. Duty, Radar & Live Telemetry\n- 6. Trips & Order Lifecycle\n- 7. Parcel Logistics & Dual-OTP\n- 8. Vehicle Management (Max 2)\n- 9. Wallet, Bank Accounts & Cashout\n- 10. Incentives & Performance Ratings\n- 11. Support & Helpdesk Tickets\n- 12. Expense Ledger\n- 13. Safety & Emergency SOS\n- 14. Real-Time Push Events & WebSockets\n- 15. Mobile Notifications",
        'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
    ],
    'variable' => [
        ['key' => 'baseUrl', 'value' => 'http://127.0.0.1:8000/api/v1', 'type' => 'string'],
        ['key' => 'token', 'value' => '', 'type' => 'string'],
        ['key' => 'bookingId', 'value' => '10492', 'type' => 'string'],
        ['key' => 'vehicleId', 'value' => '1', 'type' => 'string'],
        ['key' => 'bankAccountId', 'value' => '1', 'type' => 'string'],
    ],
    'item' => [
        [
            'name' => '1. Authentication & Onboarding',
            'item' => [
                [
                    'name' => 'API 01: Send Mobile OTP',
                    'request' => [
                        'method' => 'POST',
                        'header' => [['key' => 'Content-Type', 'value' => 'application/json']],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['phoneNumber' => '+251912345678'], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/auth/send-otp', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'auth', 'send-otp']],
                    ],
                ],
                [
                    'name' => 'API 02: Verify OTP & Issue Token',
                    'event' => [
                        [
                            'listen' => 'test',
                            'script' => [
                                'exec' => [
                                    'var jsonData = pm.response.json();',
                                    'if (jsonData.data && jsonData.data.accessToken) {',
                                    '    pm.environment.set("token", jsonData.data.accessToken);',
                                    '    pm.collectionVariables.set("token", jsonData.data.accessToken);',
                                    '}',
                                ],
                                'type' => 'text/javascript',
                            ],
                        ],
                    ],
                    'request' => [
                        'method' => 'POST',
                        'header' => [['key' => 'Content-Type', 'value' => 'application/json']],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['phoneNumber' => '+251912345678', 'otp' => '719482', 'fcmToken' => 'fcm_123'], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/auth/verify-otp', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'auth', 'verify-otp']],
                    ],
                ],
                [
                    'name' => 'API 03: Register Captain',
                    'request' => [
                        'method' => 'POST',
                        'header' => [['key' => 'Content-Type', 'value' => 'application/json']],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode([
                                'name' => 'Dawit Haile',
                                'email' => 'dawit@etiop.in',
                                'phone' => '+251912345678',
                                'vehicleType' => 'Bike',
                                'vehicleModel' => 'TVS Apache RTR',
                                'vehicleNumber' => 'ET-AA-2-10492',
                                'licenseNumber' => 'DL-ET-98214',
                            ], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/auth/register', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'auth', 'register']],
                    ],
                ],
            ],
        ],
        [
            'name' => '2. Duty & Telemetry',
            'item' => [
                [
                    'name' => 'API 13: Toggle Online/Offline Duty',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['isOnline' => true, 'activeVehicleId' => '1'], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/duty/toggle', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'duty', 'toggle']],
                    ],
                ],
                [
                    'name' => 'API 14: Today\'s Duty Summary',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/duty/summary', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'duty', 'summary']],
                    ],
                ],
                [
                    'name' => 'API 15: Background GPS Telemetry',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['latitude' => 8.9950, 'longitude' => 38.7880, 'bearing' => 180, 'speedKmph' => 35], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/duty/telemetry', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'duty', 'telemetry']],
                    ],
                ],
            ],
        ],
        [
            'name' => '3. Trips & Order Lifecycle',
            'item' => [
                [
                    'name' => 'API 17: Active Ongoing Trip',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/trips/active', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'trips', 'active']],
                    ],
                ],
                [
                    'name' => 'API 19: Accept Ride',
                    'request' => [
                        'method' => 'POST',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/trips/{{bookingId}}/accept', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'trips', '{{bookingId}}', 'accept']],
                    ],
                ],
                [
                    'name' => 'API 21: Update Status (Start Trip with OTP)',
                    'request' => [
                        'method' => 'PATCH',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['status' => 'In Progress', 'startOtp' => '7194'], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/trips/{{bookingId}}/status', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'trips', '{{bookingId}}', 'status']],
                    ],
                ],
                [
                    'name' => 'API 22: Confirm Cash Collection',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['cashCollected' => 320.00, 'isFullAmountReceived' => true], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/trips/{{bookingId}}/collect-cash', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'trips', '{{bookingId}}', 'collect-cash']],
                    ],
                ],
                [
                    'name' => 'API 23: Trip Invoice',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/trips/{{bookingId}}/invoice', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'trips', '{{bookingId}}', 'invoice']],
                    ],
                ],
            ],
        ],
        [
            'name' => '4. Wallet, Bank Accounts & Cashout',
            'item' => [
                [
                    'name' => 'API 39: Wallet Balance',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/wallet/balance', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'wallet', 'balance']],
                    ],
                ],
                [
                    'name' => 'API 41: Instant Cashout Transfer',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                            ['key' => 'Idempotency-Key', 'value' => 'csh_' . bin2hex(random_bytes(8))],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['amount' => 1200.00, 'bankAccountId' => 1], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/wallet/cashout', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'wallet', 'cashout']],
                    ],
                ],
                [
                    'name' => 'API 47: Wallet Transactions Passbook',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/wallet/transactions?page=1&limit=20', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'wallet', 'transactions']],
                    ],
                ],
            ],
        ],
        [
            'name' => '5. Incentives & Ratings',
            'item' => [
                [
                    'name' => 'API 50: Milestone Daily Targets',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/incentives/daily-targets', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'incentives', 'daily-targets']],
                    ],
                ],
                [
                    'name' => 'API 51: Claim Milestone Reward',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['tier' => 1], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/incentives/claim-tier', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'incentives', 'claim-tier']],
                    ],
                ],
            ],
        ],
        [
            'name' => '6. Safety & SOS Panic',
            'item' => [
                [
                    'name' => 'API 58: Emergency Contacts',
                    'request' => [
                        'method' => 'GET',
                        'header' => [['key' => 'Authorization', 'value' => 'Bearer {{token}}']],
                        'url' => ['raw' => '{{baseUrl}}/driver/safety/emergency-contacts', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'safety', 'emergency-contacts']],
                    ],
                ],
                [
                    'name' => 'API 59: Trigger Emergency SOS',
                    'request' => [
                        'method' => 'POST',
                        'header' => [
                            ['key' => 'Authorization', 'value' => 'Bearer {{token}}'],
                            ['key' => 'Content-Type', 'value' => 'application/json'],
                        ],
                        'body' => [
                            'mode' => 'raw',
                            'raw' => json_encode(['latitude' => 8.9950, 'longitude' => 38.7880, 'batteryLevel' => 85, 'reason' => 'Emergency Alert'], JSON_PRETTY_PRINT),
                        ],
                        'url' => ['raw' => '{{baseUrl}}/driver/safety/sos-trigger', 'host' => ['{{baseUrl}}'], 'path' => ['driver', 'safety', 'sos-trigger']],
                    ],
                ],
            ],
        ],
    ],
];

file_put_contents(__DIR__ . '/Etiop_Driver_Mobile_APIs.postman_collection.json', json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
file_put_contents(__DIR__ . '/public/Etiop_Driver_Mobile_APIs.postman_collection.json', json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "Driver Postman Collection Generated Successfully.\n";
