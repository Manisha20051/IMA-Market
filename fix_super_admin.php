<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "Demoting any existing super admins...\n";
User::withoutEvents(function () {
    User::where('role', 'super_admin')->update(['role' => 'customer', 'is_admin' => false]);
});

echo "Setting founder@imamarket.com as the only super admin...\n";
$founder = User::where('email', 'founder@imamarket.com')->first();
if (!$founder) {
    $founder = new User();
    $founder->name = 'Platform Admin';
    $founder->email = 'founder@imamarket.com';
    $founder->phone = '1234567890';
}
$founder->password = Hash::make('admin123');
$founder->role = 'super_admin';
$founder->is_admin = true;
$founder->save();

echo "Verifying...\n";
$superAdmins = User::where('role', 'super_admin')->get();
foreach ($superAdmins as $admin) {
    echo "Super Admin: {$admin->email} (is_admin: {$admin->is_admin})\n";
}
