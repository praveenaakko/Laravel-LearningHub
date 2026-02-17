<?php

use App\Http\Controllers\Topics\Vite\ViteTopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/vite')
    ->as('topics.vite.')
    ->controller(ViteTopicController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/admin', 'admin')->name('admin');
    });
