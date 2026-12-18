<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Boot the application
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\User;
use Illuminate\Support\Facades\Auth;

$user = User::where('is_admin', '!=', 'admin')->first();
if(!$user) { die("No non-admin user found"); }

Auth::login($user);

// Make a sub-request to the route
$company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
$uri = "/{$company}/admin-index/pricing/store";
echo "URI: $uri\n";

$request = Illuminate\Http\Request::create($uri, 'POST', [
    'blood_bank_name' => $user->blood_bank_name,
    'type' => 'component',
    'name' => 'PRBC',
    'price' => 100,
    '_token' => csrf_token(),
]);

// Run the request through the kernel
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . substr($response->getContent(), 0, 500) . "\n";
