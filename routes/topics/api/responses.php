<?php

use App\Http\Controllers\Api\ResponseDemo\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/responses/ok', [PostController::class, 'ok'])->name('responses.ok');
Route::post('/responses/created', [PostController::class, 'created'])->name('responses.created');
Route::get('/responses/not-found', [PostController::class, 'notFound'])->name('responses.not-found');
