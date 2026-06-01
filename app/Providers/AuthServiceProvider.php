<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Stall;
use App\Policies\ProductPolicy;
use App\Policies\StallPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Product::class => ProductPolicy::class,
        Stall::class   => StallPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
