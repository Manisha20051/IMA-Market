<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$buyer = App\Models\User::where('email', 'buyer@example.com')->first() ?? App\Models\User::factory()->create(['role' => 'customer']);
Auth::guard('web')->login($buyer);

$request = Illuminate\Http\Request::create('/seller/login', 'GET');
$response = app()->handle($request);
echo "GET /seller/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}

$request = Illuminate\Http\Request::create('/super-admin/login', 'GET');
$response = app()->handle($request);
echo "GET /super-admin/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}
