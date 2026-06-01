<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/seller/login', 'POST', [
    'email' => 'digi@example.com',
    'password' => 'seller123',
]);
$response = app()->handle($request);
echo "POST /seller/login -> Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() === 302) {
    echo "Redirects to: " . $response->headers->get('Location') . "\n";
} else {
    echo "Content: " . substr($response->getContent(), 0, 500) . "...\n";
}
