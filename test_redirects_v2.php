<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$buyer = App\Models\User::where('email', 'buyer@example.com')->first() ?? App\Models\User::factory()->create(['role' => 'customer']);
Auth::guard('web')->login($buyer);

echo "--- Logged in as BUYER ---\n";
$request = Illuminate\Http\Request::create('/seller/login', 'GET');
$response = app()->handle($request);
echo "GET /seller/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "Redirects to: " . $response->headers->get('Location') . "\n";

$request = Illuminate\Http\Request::create('/super-admin/login', 'GET');
$response = app()->handle($request);
echo "GET /super-admin/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "Redirects to: " . $response->headers->get('Location') . "\n";

Auth::guard('web')->logout();

echo "\n--- Logged in as SELLER (seller guard) ---\n";
$seller = App\Models\User::where('email', 'digi@example.com')->first();
Auth::guard('seller')->login($seller);

$request = Illuminate\Http\Request::create('/seller/login', 'GET');
$response = app()->handle($request);
echo "GET /seller/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "Redirects to: " . $response->headers->get('Location') . "\n";

Auth::guard('seller')->logout();

echo "\n--- Logged in as SUPER ADMIN (super_admin guard) ---\n";
$admin = App\Models\User::where('email', 'founder@imamarket.com')->first();
Auth::guard('super_admin')->login($admin);

$request = Illuminate\Http\Request::create('/super-admin/login', 'GET');
$response = app()->handle($request);
echo "GET /super-admin/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "Redirects to: " . $response->headers->get('Location') . "\n";

$request = Illuminate\Http\Request::create('/super-admin/dashboard', 'GET');
$response = app()->handle($request);
echo "GET /super-admin/dashboard -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "Redirects to: " . $response->headers->get('Location') . "\n";
