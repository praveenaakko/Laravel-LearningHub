<?php

use App\Http\Controllers\Topics\Sessions\DashboardController;
use App\Http\Controllers\Topics\Sessions\LoginController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/sessions')
    ->as('topics.sessions.')
    ->group(function (): void {
        Route::controller(LoginController::class)->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/login', 'show')->name('login.show');
            Route::post('/login', 'login')->name('login.perform');
            Route::post('/logout', 'logout')->name('logout');
        });

        Route::controller(DashboardController::class)->group(function (): void {
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::post('/flash', 'flash')->name('flash');
            Route::post('/remove-theme', 'removeTheme')->name('remove.theme');
        });
    });
