<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Orders\CreateOrderAction;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class OrderController
{
    public function __invoke(StoreOrderRequest $request, CreateOrderAction $createOrder): JsonResponse
    {
        $idempotencyKey = $request->header('Idempotency-Key');
        $cacheKey = 'idempotency:orders:'.$idempotencyKey;

        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey), 202)
                ->header('X-Idempotent-Replay', 'true');
        }

        $result = $createOrder($request->validated());
        Cache::put($cacheKey, $result, now()->addHours(24));

        return response()->json($result, 202)
            ->header('Location', '/api/v1/jobs/'.$result['job_id'])
            ->header('Deprecation', 'false');
    }
}
