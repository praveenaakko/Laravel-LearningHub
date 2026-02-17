<?php

use App\Http\Controllers\Api\PostController as ApiPostController;
use App\Http\Controllers\Api\V1\ArchitectureContextController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\JobStatusController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Middleware\RequireIdempotencyKey;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Controller-Based Blog Demo + Existing V1 Endpoints
|--------------------------------------------------------------------------
*/

// Existing v1 routes used by current project tests.
Route::prefix('v1')
    ->middleware(['throttle:api', 'log.requests'])
    ->as('api.v1.')
    ->group(function (): void {
        Route::get('/health', HealthController::class)->name('health');
        Route::get('/architecture/context', ArchitectureContextController::class)
            ->name('architecture.context');

        Route::post('/orders', OrderController::class)
            ->middleware(RequireIdempotencyKey::class)
            ->name('orders.store');

        Route::get('/jobs/{jobId}', JobStatusController::class)
            ->whereUuid('jobId')
            ->name('jobs.show');
    });

// apiResource routes for blog API.
Route::prefix('v1/blog')
    ->as('api.v1.blog.')
    ->group(function (): void {
        Route::apiResource('posts', ApiPostController::class);
    });

/*
|--------------------------------------------------------------------------
| Topic-Separated API Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')
    ->middleware(['throttle:api', 'log.requests'])
    ->as('api.v1.')
    ->group(function (): void {
        require base_path('routes/topics/api/routing.php');
        require base_path('routes/topics/api/middleware.php');
        require base_path('routes/topics/api/csrf.php');
        require base_path('routes/topics/api/controllers.php');
        require base_path('routes/topics/api/responses.php');
        require base_path('routes/topics/api/validation.php');
        require base_path('routes/topics/api/errors.php');
        require base_path('routes/topics/api/logging.php');
    });
