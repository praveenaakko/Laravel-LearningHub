<?php

use App\Http\Controllers\Topics\Routing\RoutingTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/routing', RoutingTopicController::class)
    ->name('topics.routing.web');
