<?php

use App\Http\Controllers\Topics\Views\AdminController;
use App\Http\Controllers\Topics\Views\HomeController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/views')
    ->as('topics.views.')
    ->group(function (): void {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/panel', [AdminController::class, 'panel'])->name('admin.panel');
    });
