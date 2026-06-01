<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$buyer = App\Models\User::where('email', 'digi@example.com')->first();
Auth::guard('web')->login($buyer);

$request = Illuminate\Http\Request::create('/seller/apply', 'GET');
$response = app()->handle($request);
echo "GET /seller/apply -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}

$request = Illuminate\Http\Request::create('/seller/dashboard', 'GET');
$response = app()->handle($request);
echo "GET /seller/dashboard -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}
