<?php

namespace App\Providers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class ResponseMacroServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Response::macro('apiSuccess', function (mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): JsonResponse {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $data,
                'meta' => $meta,
            ], $status);
        });

        Response::macro('apiError', function (string $code = 'ERROR', string $message = 'Request failed.', int $status = 400, array $details = []): JsonResponse {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => $code,
                    'message' => $message,
                    'details' => $details,
                ],
            ], $status);
        });
    }
}
