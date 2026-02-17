<?php

use App\Http\Controllers\Api\Topics\RoutingTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/routing', RoutingTopicController::class)
    ->name('topics.routing.api');
