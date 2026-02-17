<?php

use App\Http\Controllers\Api\Topics\ControllersTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/controllers', ControllersTopicController::class)
    ->name('topics.controllers.api');
