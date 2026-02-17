<?php

use App\Http\Controllers\Topics\Controllers\ControllersTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/controllers', ControllersTopicController::class)
    ->name('topics.controllers.web');
