<?php

use App\Http\Controllers\Api\Topics\CsrfTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/csrf', CsrfTopicController::class)
    ->name('topics.csrf.api');
