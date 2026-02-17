<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Topics\TopicHomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Controller-Based Blog Demo
|--------------------------------------------------------------------------
*/

Route::get('/', TopicHomeController::class)->name('home');

// Invokable controller.
Route::get('/profile', ProfileController::class)
    ->middleware(['auth', 'verified'])
    ->name('profile.show');

// Resource controller routes (route model binding + FormRequest usage in controller).
Route::resource('posts', PostController::class);

// Admin controller with controller-level middleware.
Route::prefix('admin')
    ->as('admin.')
    ->controller(AdminUserController::class)
    ->group(function (): void {
        Route::get('/users', 'index')->name('users.index');
        Route::get('/users/{user}', 'show')->name('users.show');
        Route::patch('/users/{user}/suspend', 'suspend')->name('users.suspend');
    });

/*
|--------------------------------------------------------------------------
| Topic-Separated Web Routes
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(base_path('routes/topics/web/routing.php'));
Route::middleware('web')->group(base_path('routes/topics/web/middleware.php'));
Route::middleware('web')->group(base_path('routes/topics/web/csrf.php'));
Route::middleware('web')->group(base_path('routes/topics/web/controllers.php'));
Route::middleware('web')->group(base_path('routes/topics/web/responses.php'));
Route::middleware('web')->group(base_path('routes/topics/web/views.php'));
Route::middleware('web')->group(base_path('routes/topics/web/blade.php'));
Route::middleware('web')->group(base_path('routes/topics/web/vite.php'));
Route::middleware('web')->group(base_path('routes/topics/web/urls.php'));
Route::middleware('web')->group(base_path('routes/topics/web/sessions.php'));
Route::middleware('web')->group(base_path('routes/topics/web/validation.php'));
Route::middleware('web')->group(base_path('routes/topics/web/errors.php'));
Route::middleware('web')->group(base_path('routes/topics/web/logging.php'));
