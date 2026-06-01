<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'digi@example.com')->first();
Auth::login($user);

$routes = ['/seller/dashboard', '/seller/products', '/seller/orders'];
foreach($routes as $route) {
    $request = Illuminate\Http\Request::create($route, 'GET');
    $response = app()->handle($request);
    echo $route . " -> Status: " . $response->getStatusCode() . "\n";
    if ($response->getStatusCode() === 302) {
        echo "   Redirects to: " . $response->headers->get('Location') . "\n";
    }
}
