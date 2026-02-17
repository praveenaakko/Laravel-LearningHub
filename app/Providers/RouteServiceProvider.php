<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Explicit route model binding example: resolve user by e-mail.
        Route::bind('userByEmail', function (string $value): User {
            return User::query()->where('email', $value)->firstOrFail();
        });

        // Explicit route model binding example: always resolve {post} with Post model.
        Route::model('post', Post::class);

        // Global API rate limiter used by routes with "throttle:api".
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        // Stricter limiter for write-heavy post endpoints.
        RateLimiter::for('api-post-write', function (Request $request): Limit {
            return Limit::perMinute(20)->by((string) ($request->user()?->id ?? $request->ip()));
        });
    }
}
