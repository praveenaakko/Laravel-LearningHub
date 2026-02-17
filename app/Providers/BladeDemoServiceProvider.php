<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeDemoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::directive('badge', function (string $expression): string {
            return "<?php echo '<span style=\"display:inline-block;padding:3px 8px;border-radius:999px;background:#1e293b;color:#e2e8f0;font-size:12px;\">'.e({$expression}).'</span>'; ?>";
        });
    }
}
