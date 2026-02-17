<?php

use App\Http\Controllers\Topics\Csrf\CsrfTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/csrf', CsrfTopicController::class)
    ->name('topics.csrf.web');
