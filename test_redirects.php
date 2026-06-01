<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'founder@imamarket.com')->first();
Auth::guard('web')->login($user);

$request = Illuminate\Http\Request::create('/super-admin/dashboard', 'GET');
$response = app()->handle($request);
echo "Super Admin Dashboard Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
}
