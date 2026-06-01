<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing guest access...\n";
$request = Illuminate\Http\Request::create('/seller/dashboard', 'GET');
$response = app()->handle($request);
echo "/seller/dashboard (guest) -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "   Redirects to: " . $response->headers->get('Location') . "\n";

echo "\nTesting buyer access...\n";
$buyer = App\Models\User::where('email', 'buyer@example.com')->first() ?? App\Models\User::factory()->create(['role' => 'customer']);
Auth::guard('web')->login($buyer);

$request = Illuminate\Http\Request::create('/seller/dashboard', 'GET');
$response = app()->handle($request);
echo "/seller/dashboard (buyer) -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "   Redirects to: " . $response->headers->get('Location') . "\n";

Auth::guard('web')->logout();

echo "\nTesting seller access (web guard only)...\n";
$seller = App\Models\User::where('email', 'digi@example.com')->first();
Auth::guard('web')->login($seller);
$request = Illuminate\Http\Request::create('/seller/dashboard', 'GET');
$response = app()->handle($request);
echo "/seller/dashboard (seller web) -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) echo "   Redirects to: " . $response->headers->get('Location') . "\n";

echo "\nTesting seller access (seller guard)...\n";
Auth::guard('web')->logout();
Auth::guard('seller')->login($seller);
$request = Illuminate\Http\Request::create('/seller/dashboard', 'GET');
// In a CLI script, session handling across guards is tricky without proper middleware simulation, but let's test it:
$response = app()->handle($request);
echo "/seller/dashboard (seller guard) -> Status: " . $response->getStatusCode() . "\n";

