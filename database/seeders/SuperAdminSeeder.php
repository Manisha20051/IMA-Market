<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SUPER_ADMIN_PASSWORD');

        if (! $password && ! app()->environment('testing')) {
            throw new \RuntimeException('SUPER_ADMIN_PASSWORD must be set before provisioning the super admin.');
        }

        User::updateOrCreate(
            ['email' => config('marketplace.super_admin_email', 'founder@imamarket.com')],
            [
                'name'              => env('SUPER_ADMIN_NAME', 'IMA MARKET Founder'),
                'password'          => Hash::make($password ?: 'Admin@IMA2026!'),
                'role'              => User::ROLE_SUPER_ADMIN,
                'is_admin'          => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
