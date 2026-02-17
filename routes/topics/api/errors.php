<?php

use App\Http\Controllers\Topics\Errors\ErrorDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/errors')
    ->as('topics.errors.')
    ->controller(ErrorDemoController::class)
    ->group(function (): void {
        Route::get('/abort', 'apiAbort')->name('abort');
        Route::get('/model-not-found', 'apiModelNotFound')->name('model-not-found');
        Route::post('/validation', 'apiValidation')->name('validation');
        Route::get('/custom', 'apiCustomException')->name('custom');
    });
