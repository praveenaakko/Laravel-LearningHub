<?php

use App\Http\Controllers\Api\Topics\MiddlewareTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/middleware', MiddlewareTopicController::class)
    ->name('topics.middleware.api');
