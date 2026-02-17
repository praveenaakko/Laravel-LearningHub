<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewDemoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::share('sharedPlatformName', 'Laravel Learning Hub');
        View::share('sharedDocsHint', 'Clear compiled views with: php artisan view:clear');

        View::composer(['views-demo.*'], function ($view): void {
            $view->with('composerData', [
                'renderedAt' => now()->toDateTimeString(),
                'environment' => app()->environment(),
                'composerMessage' => 'Injected by ViewDemoServiceProvider composer.',
            ]);
        });
    }
}
