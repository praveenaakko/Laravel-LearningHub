<?php

use App\Http\Controllers\Topics\Validation\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/validation')
    ->as('topics.validation.')
    ->controller(UserController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/users/create', 'create')->name('users.create');
        Route::post('/users', 'store')->name('users.store');
        Route::get('/users/{userId}/edit', 'edit')->name('users.edit');
        Route::put('/users/{userId}', 'update')->name('users.update');

        // Basic inline validation demo.
        Route::post('/basic', 'basic')->name('basic');
    });
