<?php

use App\Http\Controllers\Topics\Logging\LoggingDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/logging')
    ->as('topics.logging.')
    ->controller(LoggingDemoController::class)
    ->group(function (): void {
        Route::post('/api-error', 'apiError')->name('api-error');
        Route::post('/structured', 'apiStructured')->name('structured');
    });
