<?php

use App\Http\Controllers\Topics\Urls\UrlTopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('topics/urls')
    ->as('topics.urls.')
    ->controller(UrlTopicController::class)
    ->group(function (): void {
        // Named route and URL generation dashboard.
        Route::get('/', 'index')->name('index');

        // Route with required and optional parameters.
        Route::get('/params/{name}/{tab?}', 'params')->name('params');

        // Route model binding by slug via Post::getRouteKeyName().
        Route::get('/posts/{post}', 'postShow')->name('posts.show');

        // Signed routes.
        Route::get('/signed-access', 'signed')
            ->middleware('signed')
            ->name('signed');

        Route::get('/temporary-access', 'temporary')
            ->middleware('signed')
            ->name('temporary');

        // Redirect examples.
        Route::get('/redirect/hub', 'redirectToHub')->name('redirect.hub');
        Route::get('/redirect/params', 'redirectToParams')->name('redirect.params');
        Route::redirect('/legacy-home', '/', 301)->name('legacy.home');
    });
