<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('contact', static function (Request $request): Limit {
            return Limit::perMinutes(10, 5)->by((string) ($request->header('CF-Connecting-IP') ?: $request->ip()));
        });

        RateLimiter::for('events', static function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) ($request->header('CF-Connecting-IP') ?: $request->ip()));
        });
    }
}
