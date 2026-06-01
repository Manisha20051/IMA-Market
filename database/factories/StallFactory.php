<?php

namespace Database\Factories;

use App\Models\Stall;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StallFactory extends Factory
{
    protected $model = Stall::class;

    public function definition(): array
    {
        $name = fake()->company();

        return [
            'owner_id'      => User::factory(),
            'name'          => $name,
            'slug'          => Stall::uniqueSlug($name),
            'category'      => 'Fashion',
            'description'   => fake()->sentence(),
            'phone'         => fake()->phoneNumber(),
            'email'         => fake()->safeEmail(),
            'address'       => fake()->address(),
            'aadhaar_front' => 'verification/aadhaar/test-front.jpg',
            'aadhaar_back'  => 'verification/aadhaar/test-back.jpg',
            'shop_photo'    => 'verification/shop/test-shop.jpg',
            'status'        => Stall::STATUS_PENDING,
            'verified'      => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status'      => Stall::STATUS_APPROVED,
            'verified'    => true,
            'approved_at' => now(),
        ]);
    }

    public function rejected(?string $reason = null): static
    {
        return $this->state(fn () => [
            'status'           => Stall::STATUS_REJECTED,
            'verified'         => false,
            'rejection_reason' => $reason ?? 'Documents unclear.',
        ]);
    }
}
