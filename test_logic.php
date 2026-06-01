<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'digi@example.com')->first();
echo "isSeller: " . ($user->isSeller() ? 'true' : 'false') . "\n";
echo "stall?->isApproved: " . ($user->stall?->isApproved() ? 'true' : 'false') . "\n";
echo "ownedStall?->status: " . $user->ownedStall?->status . "\n";
echo "stall?->status: " . $user->stall?->status . "\n";
