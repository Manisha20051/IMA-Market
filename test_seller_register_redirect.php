<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test 1: Verified Seller (logged into seller guard)
$user = App\Models\User::where('email', 'digi@example.com')->first();
Auth::guard('seller')->login($user);

$request = Illuminate\Http\Request::create('/seller/apply', 'GET');
$response = app()->handle($request);
echo "Test 1 (Seller Guard) GET /seller/apply -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}
Auth::guard('seller')->logout();

// Test 2: Verified Seller (logged into web guard)
Auth::guard('web')->login($user);
$request2 = Illuminate\Http\Request::create('/seller/apply', 'GET');
$response2 = app()->handle($request2);
echo "Test 2 (Web Guard) GET /seller/apply -> Status: " . $response2->getStatusCode() . "\n";
if ($response2->getStatusCode() === 302) {
    echo "Redirects to: " . $response2->headers->get('Location') . "\n";
}
Auth::guard('web')->logout();

