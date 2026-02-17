<?php

use App\Http\Controllers\Topics\Errors\ErrorDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/errors')
    ->as('topics.errors.')
    ->controller(ErrorDemoController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/validation', 'validationWeb')->name('validation');
        Route::get('/abort', 'abortDemo')->name('abort');
        Route::get('/model-not-found', 'modelNotFound')->name('model-not-found');
        Route::get('/custom-exception', 'customException')->name('custom-exception');
        Route::get('/server-error', 'serverError')->name('server-error');
    });
