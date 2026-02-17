<?php

use App\Http\Controllers\Topics\Blade\BladeDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/blade')
    ->as('topics.blade.')
    ->controller(BladeDemoController::class)
    ->group(function (): void {
        Route::get('/', 'home')->name('home');
        Route::post('/submit', 'submit')->name('submit');
        Route::get('/admin', 'admin')->name('admin');
    });
