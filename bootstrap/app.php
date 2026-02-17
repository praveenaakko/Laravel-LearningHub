<?php

use App\Http\Middleware\AfterResponseLogger;
use App\Http\Middleware\ApiThrottleMiddleware;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\LogRequests;
use App\Http\Middleware\RequestIdMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware (runs on every request).
        $middleware->append([
            LogRequests::class,
            AfterResponseLogger::class,
        ]);

        // Group middleware.
        $middleware->web(append: [
            LogRequests::class,
        ]);

        $middleware->api(prepend: [
            RequestIdMiddleware::class,
        ], append: [
            LogRequests::class,
        ]);

        // Route middleware aliases.
        $middleware->alias([
            'log.requests' => LogRequests::class,
            'role' => EnsureUserIsAdmin::class,
            'api.throttle' => ApiThrottleMiddleware::class,
        ]);

        // Exclude webhook endpoint from CSRF verification.
        $middleware->validateCsrfTokens(except: [
            'webhooks/demo',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (ModelNotFoundException $e): void {
            Log::notice('Model not found exception captured.', [
                'model' => $e->getModel(),
                'ids' => $e->getIds(),
            ]);
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $requestId = $request->attributes->get('request_id') ?? $request->header('X-Request-Id');

            if ($e instanceof ValidationException) {
                return response()->json([
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Request validation failed.',
                    'details' => $e->errors(),
                    'request_id' => $requestId,
                ], 422);
            }

            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'code' => 'RESOURCE_NOT_FOUND',
                    'message' => 'Requested resource could not be found.',
                    'details' => [
                        'model' => $e->getModel(),
                    ],
                    'request_id' => $requestId,
                ], 404);
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $code = $status >= 500 ? 'INTERNAL_ERROR' : 'REQUEST_ERROR';
            $message = $status >= 500 ? 'An unexpected error occurred.' : ($e->getMessage() ?: 'Request failed.');

            return response()->json([
                'code' => $code,
                'message' => $message,
                'details' => [],
                'request_id' => $requestId,
            ], $status);
        });
    })->create();
