<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('request.incoming', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'route' => $request->route()?->getName(),
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
        ]);

        /** @var Response $response */
        $response = $next($request);

        return $response;
    }
}
