<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/super-admin/login', 'POST', [
    'email' => 'founder@imamarket.com',
    'password' => 'admin123',
]);
$response = app()->handle($request);
echo "POST /super-admin/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
} else {
    echo "Content: " . substr($response->getContent(), 0, 500) . "...\n";
}

$admin = App\Models\User::where('email', 'founder@imamarket.com')->first();
Auth::guard('super_admin')->login($admin);
$request2 = Illuminate\Http\Request::create('/super-admin/dashboard', 'GET');
$response2 = app()->handle($request2);
echo "GET /super-admin/dashboard -> Status: " . $response2->getStatusCode() . "\n";
