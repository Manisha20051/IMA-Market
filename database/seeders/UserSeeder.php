<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Rahul Sharma', 'email' => 'rahul@example.com', 'phone' => '9111111111'],
            ['name' => 'Priya Patel', 'email' => 'priya@example.com', 'phone' => '9222222222'],
            ['name' => 'Amit Kumar', 'email' => 'amit@example.com', 'phone' => '9333333333'],
            ['name' => 'Sneha Gupta', 'email' => 'sneha@example.com', 'phone' => '9444444444'],
            ['name' => 'Vikram Singh', 'email' => 'vikram@example.com', 'phone' => '9555555555'],
        ];

        foreach ($customers as $customer) {
            User::create(array_merge($customer, [
                'password' => 'password',
                'is_admin' => false,
                'role' => 'customer',
                'email_verified_at' => now(),
            ]));
        }
    }
}
