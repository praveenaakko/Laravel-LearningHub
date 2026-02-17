<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireIdempotencyKey
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (! $request->hasHeader('Idempotency-Key')) {
            return response()->json([
                'code' => 'MISSING_IDEMPOTENCY_KEY',
                'message' => 'Idempotency-Key header is required for this endpoint.',
                'details' => [],
                'request_id' => $request->attributes->get('request_id'),
            ], 400);
        }

        return $next($request);
    }
}
