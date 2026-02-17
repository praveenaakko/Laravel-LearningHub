<?php

namespace App\Providers;

use App\Application\Support\LaravelRequestContext;
use App\Contracts\RequestContext;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RequestContext::class, function ($app): LaravelRequestContext {
            return new LaravelRequestContext($app['request']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
