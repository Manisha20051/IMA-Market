<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust all proxies — required for ngrok, Cloudflare, load balancers
        // This ensures HTTPS is detected correctly and CSRF works
        $middleware->trustProxies(at: '*');
        // Seller onboarding paths that should NOT be treated as "seller portal"
        // These are accessible by guests and regular buyers
        $sellerOnboardingPaths = ['seller/apply', 'seller/pending', 'seller/register'];

        $middleware->redirectGuestsTo(function ($request) use ($sellerOnboardingPaths) {
            $path = ltrim($request->path(), '/');

            // Don't redirect guests away from seller onboarding pages —
            // let the controller handle auth logic itself
            foreach ($sellerOnboardingPaths as $onboarding) {
                if (str_starts_with($path, $onboarding)) {
                    return route('login');
                }
            }

            if (str_starts_with($path, 'seller')) {
                return route('seller.login');
            }

            if (str_starts_with($path, 'super-admin')) {
                return route('super-admin.login');
            }

            return route('login');
        });
        $middleware->redirectUsersTo(function ($request) use ($sellerOnboardingPaths) {
            $path = ltrim($request->path(), '/');

            // Never redirect users away from seller onboarding pages
            foreach ($sellerOnboardingPaths as $onboarding) {
                if (str_starts_with($path, $onboarding)) {
                    return route('home');
                }
            }

            if (str_starts_with($path, 'super-admin')) {
                return route('super-admin.dashboard');
            }

            if (str_starts_with($path, 'seller')) {
                return route('seller.dashboard');
            }

            return route('home');
        });

        $middleware->alias([
            'super_admin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'role'        => \App\Http\Middleware\EnsureRole::class,
            'seller'      => \App\Http\Middleware\EnsureSellerHasStall::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
