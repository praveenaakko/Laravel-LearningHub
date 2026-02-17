<?php

use App\Http\Controllers\Topics\Validation\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/topics/validation/users', [UserController::class, 'apiStore'])
    ->name('topics.validation.users.store');
