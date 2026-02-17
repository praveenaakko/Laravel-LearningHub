<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiThrottleMiddleware
{
    public function __construct(private readonly RateLimiter $limiter)
    {
    }

    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1): Response
    {
        $key = sprintf(
            'api-throttle:%s:%s:%s',
            $request->user()?->id ?? 'guest',
            $request->ip(),
            $request->path()
        );

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            $retryAfter = $this->limiter->availableIn($key);

            return response()->json([
                'code' => 'RATE_LIMITED',
                'message' => 'Too many requests.',
                'details' => ['retry_after_seconds' => $retryAfter],
                'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            ], 429, [
                'Retry-After' => (string) $retryAfter,
                'X-RateLimit-Limit' => (string) $maxAttempts,
                'X-RateLimit-Remaining' => '0',
            ]);
        }

        $this->limiter->hit($key, $decayMinutes * 60);

        /** @var Response $response */
        $response = $next($request);

        $remaining = max(0, $maxAttempts - $this->limiter->attempts($key));
        $response->headers->set('X-RateLimit-Limit', (string) $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', (string) $remaining);

        return $response;
    }
}
