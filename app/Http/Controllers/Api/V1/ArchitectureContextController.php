<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\RequestContext;
use Illuminate\Http\JsonResponse;

class ArchitectureContextController
{
    public function __invoke(RequestContext $context): JsonResponse
    {
        return response()->json([
            'contract' => RequestContext::class,
            'implementation' => $context::class,
            'trace' => $context->traceContext(),
        ]);
    }
}
