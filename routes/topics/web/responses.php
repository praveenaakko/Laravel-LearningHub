<?php

use App\Http\Controllers\ResponseDemo\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/topics/responses', [PostController::class, 'index'])->name('responses.demo.web');
Route::get('/topics/responses/string', [PostController::class, 'string'])->name('responses.string');
Route::get('/topics/responses/json', [PostController::class, 'json'])->name('responses.json');
Route::post('/topics/responses/redirect-flash', [PostController::class, 'redirectWithFlash'])->name('responses.redirect.flash');
Route::get('/topics/responses/download', [PostController::class, 'download'])->name('responses.download');
Route::get('/topics/responses/stream', [PostController::class, 'stream'])->name('responses.stream');
Route::get('/topics/responses/headers', [PostController::class, 'headers'])->name('responses.headers');
Route::get('/topics/responses/cookies', [PostController::class, 'cookies'])->name('responses.cookies');
