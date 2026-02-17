<?php

use App\Http\Controllers\Topics\Logging\LoggingDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/logging')
    ->as('topics.logging.')
    ->controller(LoggingDemoController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/levels', 'levels')->name('levels');
        Route::post('/context', 'context')->name('context');
        Route::post('/payments', 'payments')->name('payments');
        Route::get('/throw-exception', 'throwException')->name('throw-exception');
    });
