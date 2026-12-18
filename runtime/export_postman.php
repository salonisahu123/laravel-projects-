<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$routes = app('router')->getRoutes();
$collection = [
    'info' => [
        'name' => 'Runtime HRMS API Collection',
        'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'
    ],
    'item' => []
];

$domain = 'https://somya.acttconnect.com';

foreach ($routes as $route) {
    if (strpos($route->uri(), 'api/') === 0 || strpos($route->uri(), 'iclock/') === 0) {
        $methods = array_diff($route->methods(), ['HEAD']);
        $method = reset($methods) ?: 'GET';
        
        $item = [
            'name' => $route->uri(),
            'request' => [
                'method' => $method,
                'header' => [
                    [
                        'key' => 'Accept',
                        'value' => 'application/json',
                        'type' => 'text'
                    ]
                ],
                'url' => [
                    'raw' => $domain . '/' . $route->uri(),
                    'host' => explode('.', preg_replace('#^https?://#', '', $domain)),
                    'path' => explode('/', $route->uri())
                ]
            ],
            'response' => []
        ];

        // Add dummy body for POST/PUT
        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $item['request']['body'] = [
                'mode' => 'raw',
                'raw' => "{\n\t\n}",
                'options' => [
                    'raw' => [
                        'language' => 'json'
                    ]
                ]
            ];
            $item['request']['header'][] = [
                'key' => 'Content-Type',
                'value' => 'application/json',
                'type' => 'text'
            ];
        }

        $collection['item'][] = $item;
    }
}

file_put_contents('postman_collection.json', json_encode($collection, JSON_PRETTY_PRINT));
echo "Postman collection generated at postman_collection.json\n";
