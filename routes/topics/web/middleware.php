<?php

use App\Http\Controllers\Topics\Middleware\MiddlewareTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/middleware', MiddlewareTopicController::class)
    ->name('topics.middleware.web');
